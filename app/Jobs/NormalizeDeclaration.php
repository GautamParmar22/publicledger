<?php

namespace App\Jobs;

use App\Models\SourceDocument;
use App\Models\SourceSnapshot;
use App\Services\DataSources\MyNeta\MyNetaNormalizer;
use App\Services\DataSources\MyNeta\MyNetaImporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NormalizeDeclaration implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $documentId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $documentId)
    {
        // GP - 21-08-2026 code comment - Construct normalize declaration job
        $this->documentId = $documentId;
    }

    /**
     * Execute the job.
     */
    public function handle(MyNetaNormalizer $normalizer, MyNetaImporter $importer): void
    {
        // GP - 21-08-2026 code comment - Normalize and import candidate affidavit data
        
        $document = SourceDocument::find($this->documentId);
        if (!$document) {
            Log::error("Source document not found: {$this->documentId}");
            return;
        }

        $snapshot = SourceSnapshot::where('source_document_id', $document->id)->latest()->first();
        if (!$snapshot || empty($snapshot->normalized_payload)) {
            Log::error("No parsed payload found for document ID: {$document->id}");
            $document->update(['status' => 'failed']);
            return;
        }

        Log::info("Normalizing and importing candidate document: {$document->id}");

        // Normalize
        $normalizedData = $normalizer->normalize($snapshot->normalized_payload);

        // Import inside transactional block
        try {
            $importer->import($normalizedData, $document);
            $document->update(['status' => 'completed']);
            Log::info("Import completed successfully for candidate document ID: {$document->id}");
        } catch (\Exception $e) {
            Log::error("Import failed for candidate document ID {$document->id}: " . $e->getMessage(), ['exception' => $e]);
            $document->update(['status' => 'failed']);
        }
    }
}
