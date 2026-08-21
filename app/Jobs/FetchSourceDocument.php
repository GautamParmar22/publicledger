<?php

namespace App\Jobs;

use App\Models\SourceDocument;
use App\Models\SourceSnapshot;
use App\Services\Scraping\ScrapingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class FetchSourceDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $documentId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $documentId)
    {
        // GP - 21-08-2026 code comment - Construct fetch source document job
        $this->documentId = $documentId;
    }

    /**
     * Execute the job.
     */
    public function handle(ScrapingService $scrapingService): void
    {
        // GP - 21-08-2026 code comment - Fetch candidate profile page and save snapshot
        
        $document = SourceDocument::find($this->documentId);
        if (!$document) {
            Log::error("Source document not found: {$this->documentId}");
            return;
        }

        Log::info("Fetching candidate document ID: {$document->id} (URL: {$document->url})");

        // Safe HTTP fetch (respects rate limits, redirects and SSRF checks)
        $fetchResult = $scrapingService->fetchPricingPage($document->url);
        
        if (!$fetchResult['success']) {
            $document->update([
                'status' => 'failed',
                'http_status' => $fetchResult['status']
            ]);
            Log::error("Failed to fetch candidate document {$document->id}: " . $fetchResult['error']);
            return;
        }

        $html = $fetchResult['content'];

        // Save raw content in snapshot
        SourceSnapshot::create([
            'source_document_id' => $document->id,
            'content_type' => 'text/html',
            'content_hash' => md5($html),
            'raw_content' => $html,
            'fetched_at' => now(),
            'parser_version' => '1.0'
        ]);

        $document->update([
            'status' => 'fetched',
            'http_status' => $fetchResult['status'],
            'fetched_at' => now(),
            'content_hash' => md5($html)
        ]);

        // Dispatch parser job
        ParseSourceDocument::dispatch($document->id);
    }
}
