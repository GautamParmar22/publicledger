<?php

namespace App\Livewire;

use App\Jobs\DiscoverSourceCollection;
use App\Jobs\FetchSourceDocument;
use App\Models\Source;
use App\Models\SourceCollection;
use App\Models\SourceDocument;
use App\Services\DataSources\MyNeta\MyNetaFetcher;
use App\Services\DataSources\MyNeta\MyNetaParser;
use App\Services\DataSources\MyNeta\MyNetaNormalizer;
use App\Services\DataSources\MyNeta\MyNetaImporter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class SourceManager extends Component
{
    public string $newCollectionName = '';
    public string $newCollectionUrl = '';
    public string $manualUrl = '';
    public string $importMode = 'sync'; // 'sync' or 'async'
    public bool $isImporting = false;

    /**
     * Create a new crawl collection.
     */
    public function createCollection(): void
    {
        // GP - 21-08-2026 code comment - Register a candidate index URL as a collection
        
        $this->validate([
            'newCollectionName' => 'required|string|min:3',
            'newCollectionUrl' => 'required|url'
        ]);

        $source = Source::firstOrCreate([
            'slug' => 'myneta'
        ], [
            'name' => 'MyNeta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        SourceCollection::create([
            'source_id' => $source->id,
            'name' => $this->newCollectionName,
            'collection_type' => 'index_page',
            'index_url' => $this->newCollectionUrl,
            'status' => 'pending'
        ]);

        $this->newCollectionName = '';
        $this->newCollectionUrl = '';
        session()->flash('success', 'Collection registered successfully!');
    }

    /**
     * Dispatch discovery crawl job to background worker queue.
     */
    public function runDiscovery(int $collectionId): void
    {
        // GP - 21-08-2026 code comment - Dispatch crawler discover collection background job
        
        $collection = SourceCollection::find($collectionId);
        if ($collection) {
            $collection->update(['status' => 'pending']);
            DiscoverSourceCollection::dispatch($collectionId);
            session()->flash('success', "Discovery queue job dispatched for: {$collection->name}!");
        }
    }

    /**
     * Dispatch a single document fetch queue job.
     */
    public function dispatchFetchJob(int $documentId): void
    {
        // GP - 21-08-2026 code comment - Dispatch document fetch background queue job
        
        $document = SourceDocument::find($documentId);
        if ($document) {
            $document->update(['status' => 'pending']);
            FetchSourceDocument::dispatch($documentId);
            session()->flash('success', "Fetch queue job dispatched for Document #{$documentId}!");
        }
    }

    /**
     * Run manual single candidate URL import.
     */
    public function runManualImport(
        MyNetaFetcher $fetcher,
        MyNetaParser $parser,
        MyNetaNormalizer $normalizer,
        MyNetaImporter $importer
    ): void {
        // GP - 21-08-2026 code comment - Run single URL manual import or dispatch background worker
        
        $this->validate([
            'manualUrl' => 'required|url'
        ]);

        $this->isImporting = true;

        $source = Source::firstOrCreate([
            'slug' => 'myneta'
        ], [
            'name' => 'MyNeta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        $parts = parse_url($this->manualUrl);
        parse_str($parts['query'] ?? '', $queryParts);
        $extId = $queryParts['candidate_id'] ?? null;

        $doc = SourceDocument::updateOrCreate([
            'url' => $this->manualUrl
        ], [
            'source_id' => $source->id,
            'document_type' => 'html',
            'external_id' => $extId,
            'status' => 'pending',
            'parser_version' => '1.0'
        ]);

        if ($this->importMode === 'async') {
            FetchSourceDocument::dispatch($doc->id);
            session()->flash('success', "Background Queue Job dispatched for URL: {$this->manualUrl}");
            $this->manualUrl = '';
            $this->isImporting = false;
            return;
        }

        // Sync execution
        $fetchResult = $fetcher->fetch($this->manualUrl);
        if (!$fetchResult['success']) {
            $doc->update(['status' => 'failed']);
            session()->flash('error', "Fetch failed: {$fetchResult['error']}");
            $this->isImporting = false;
            return;
        }

        $html = $fetchResult['content'];
        $doc->update([
            'http_status' => $fetchResult['status'],
            'fetched_at' => now(),
            'status' => 'fetched'
        ]);

        $parsed = $parser->parse($html);
        if (empty($parsed['candidate_name'])) {
            $doc->update(['status' => 'failed']);
            session()->flash('error', "Parser failed: Empty candidate name returned.");
            $this->isImporting = false;
            return;
        }

        $normalized = $normalizer->normalize($parsed);
        $declaration = $importer->import($normalized, $doc);

        $doc->update(['status' => 'completed']);
        session()->flash('success', "Imported candidate: {$declaration->person->full_name} successfully!");
        $this->manualUrl = '';
        $this->isImporting = false;
    }

    public function render()
    {
        // GP - 21-08-2026 code comment - Render scraper & queue worker management page
        
        $pendingQueueJobs = DB::table('jobs')->count();
        $failedQueueJobs = DB::table('failed_jobs')->count();

        $sources = Source::withCount(['documents', 'collections'])->get();
        $collections = SourceCollection::with('source')->latest()->get();
        $recentDocuments = SourceDocument::with('source')->latest()->take(10)->get();

        $completedDocsCount = SourceDocument::where('status', 'completed')->count();
        $pendingDocsCount = SourceDocument::where('status', 'pending')->count();
        $failedDocsCount = SourceDocument::where('status', 'failed')->count();

        return view('livewire.source-manager', [
            'sources' => $sources,
            'collections' => $collections,
            'recentDocuments' => $recentDocuments,
            'pendingQueueJobs' => $pendingQueueJobs,
            'failedQueueJobs' => $failedQueueJobs,
            'completedDocsCount' => $completedDocsCount,
            'pendingDocsCount' => $pendingDocsCount,
            'failedDocsCount' => $failedDocsCount,
        ]);
    }
}
