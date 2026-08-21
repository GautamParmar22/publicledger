<?php

namespace App\Jobs;

use App\Models\SourceCollection;
use App\Models\SourceDocument;
use App\Services\Scraping\ScrapingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DiscoverSourceCollection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $collectionId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $collectionId)
    {
        // GP - 21-08-2026 code comment - Construct source collection discovery job
        $this->collectionId = $collectionId;
    }

    /**
     * Execute the job.
     */
    public function handle(ScrapingService $scrapingService): void
    {
        // GP - 21-08-2026 code comment - Execute source collection candidate URL discovery crawling
        
        $collection = SourceCollection::find($this->collectionId);
        if (!$collection) {
            Log::error("Source collection not found: {$this->collectionId}");
            return;
        }

        $collection->update(['status' => 'crawling']);
        Log::info("Discovering candidate URLs for collection: {$collection->name} (URL: {$collection->index_url})");

        // Fetch index URL safely
        $fetchResult = $scrapingService->fetchPricingPage($collection->index_url);
        if (!$fetchResult['success']) {
            $collection->update(['status' => 'failed', 'metadata' => ['error' => $fetchResult['error']]]);
            Log::error("Failed to fetch collection index URL {$collection->index_url}: " . $fetchResult['error']);
            return;
        }

        $html = $fetchResult['content'];

        // Extract links matching candidate.php
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $xpath = new \DOMXPath($dom);

        $links = [];
        $anchors = $xpath->query('//a');
        
        // Parse original URL parts to resolve relative links
        $parts = parse_url($collection->index_url);
        $baseUrl = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? 'myneta.info');
        $basePath = isset($parts['path']) ? dirname($parts['path']) : '';
        $basePath = $basePath === '\\' || $basePath === '/' ? '' : $basePath;

        foreach ($anchors as $anchor) {
            $href = $anchor->getAttribute('href');
            if (str_contains($href, 'candidate.php')) {
                // Resolve relative URLs
                if (!preg_match('/^https?:\/\//i', $href)) {
                    if (str_starts_with($href, '/')) {
                        $href = $baseUrl . $href;
                    } else {
                        $href = $baseUrl . ($basePath ? '/' . trim($basePath, '/') : '') . '/' . $href;
                    }
                }

                // Parse candidate_id parameter to ensure valid candidate URL
                $candidateParts = parse_url($href);
                if (isset($candidateParts['query'])) {
                    parse_str($candidateParts['query'], $queryParts);
                    if (isset($queryParts['candidate_id'])) {
                        $links[$href] = $queryParts['candidate_id'];
                    }
                }
            }
        }

        $discoveredCount = 0;
        $delay = 0; // rate limit: stagger requests by 2 seconds
        
        foreach ($links as $url => $candidateId) {
            // Idempotent creation of SourceDocument
            $doc = SourceDocument::updateOrCreate([
                'url' => $url
            ], [
                'source_id' => $collection->source_id,
                'source_collection_id' => $collection->id,
                'document_type' => 'html',
                'external_id' => $candidateId,
                'status' => 'pending'
            ]);

            // Dispatch fetcher job with delay for rate limiting
            FetchSourceDocument::dispatch($doc->id)->delay(now()->addSeconds($delay));
            $discoveredCount++;
            $delay += 2; // Stagger crawling candidates
        }

        $collection->update([
            'status' => 'completed',
            'last_crawled_at' => now(),
            'metadata' => array_merge($collection->metadata ?? [], [
                'discovered_count' => $discoveredCount
            ])
        ]);

        Log::info("Collection discovery completed. Discovered {$discoveredCount} candidate documents.");
    }
}
