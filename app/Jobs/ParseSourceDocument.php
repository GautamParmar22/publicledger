<?php

namespace App\Jobs;

use App\Models\SourceDocument;
use App\Models\SourceSnapshot;
use App\Services\DataSources\MyNeta\MyNetaParser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ParseSourceDocument implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $documentId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $documentId)
    {
        // GP - 21-08-2026 code comment - Construct parse source document job
        $this->documentId = $documentId;
    }

    /**
     * Execute the job.
     */
    public function handle(MyNetaParser $parser): void
    {
        // GP - 21-08-2026 code comment - Parse candidate profile HTML snapshot
        
        $document = SourceDocument::find($this->documentId);
        if (!$document) {
            Log::error("Source document not found: {$this->documentId}");
            return;
        }

        $snapshot = SourceSnapshot::where('source_document_id', $document->id)->latest()->first();
        if (!$snapshot) {
            Log::error("No snapshots found for document ID: {$document->id}");
            $document->update(['status' => 'failed']);
            return;
        }

        Log::info("Parsing document snapshot ID: {$snapshot->id}");

        // Parse HTML content
        $parsedData = $parser->parse($snapshot->raw_content);
        
        if (empty($parsedData['candidate_name'])) {
            Log::error("Failed to parse candidate profile: candidate name not found.");
            $document->update(['status' => 'failed']);
            return;
        }

        // Save normalized parsed result inside snapshot
        $snapshot->update([
            'normalized_payload' => $parsedData
        ]);

        $document->update([
            'status' => 'parsed',
            'parser_version' => '1.0'
        ]);

        // Dispatch normalizer & importer job
        NormalizeDeclaration::dispatch($document->id);
    }
}
