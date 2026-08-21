<?php

namespace App\Console\Commands;

use App\Models\Source;
use App\Models\SourceDocument;
use App\Models\SourceSnapshot;
use App\Services\DataSources\MyNeta\MyNetaFetcher;
use App\Services\DataSources\MyNeta\MyNetaParser;
use App\Services\DataSources\MyNeta\MyNetaNormalizer;
use App\Services\DataSources\MyNeta\MyNetaImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ImportUrlCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'political:import-url {url}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manually import a single candidate profile URL from MyNeta';

    /**
     * Execute the console command.
     */
    public function handle(
        MyNetaFetcher $fetcher,
        MyNetaParser $parser,
        MyNetaNormalizer $normalizer,
        MyNetaImporter $importer
    ): int {
        // GP - 21-08-2026 code comment - Handle console command execution for single URL import
        
        $url = $this->argument('url');
        $this->info("Starting manual import for URL: {$url}");

        // 1. Resolve MyNeta Source in DB
        $source = Source::firstOrCreate([
            'slug' => 'myneta'
        ], [
            'name' => 'MyNeta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        // 2. Fetch page Safely
        $this->info("Fetching content (checking SSRF protections)...");
        $fetchResult = $fetcher->fetch($url);

        if (!$fetchResult['success']) {
            $this->error("Failed to fetch page: " . $fetchResult['error']);
            return Command::FAILURE;
        }

        $html = $fetchResult['content'];
        $httpStatus = $fetchResult['status'];

        // Extract external ID (candidate_id) from URL if present
        $externalId = null;
        $parts = parse_url($url);
        if (isset($parts['query'])) {
            parse_str($parts['query'], $queryParts);
            $externalId = $queryParts['candidate_id'] ?? null;
        }

        // 3. Create or update SourceDocument
        $document = SourceDocument::updateOrCreate([
            'url' => $url
        ], [
            'source_id' => $source->id,
            'document_type' => 'html',
            'external_id' => $externalId,
            'status' => 'fetched',
            'http_status' => $httpStatus,
            'fetched_at' => now(),
            'parser_version' => '1.0'
        ]);

        // 4. Save SourceSnapshot
        SourceSnapshot::create([
            'source_document_id' => $document->id,
            'content_type' => 'text/html',
            'content_hash' => md5($html),
            'raw_content' => $html,
            'fetched_at' => now(),
            'parser_version' => '1.0'
        ]);

        // 5. Parse content
        $this->info("Parsing HTML content...");
        $parsed = $parser->parse($html);

        if (empty($parsed['candidate_name'])) {
            $this->error("Failed to parse candidate profile: candidate name could not be found.");
            $document->update(['status' => 'failed']);
            return Command::FAILURE;
        }

        // 6. Normalize data
        $this->info("Normalizing data structures...");
        $normalized = $normalizer->normalize($parsed);

        // 7. Persist to DB
        $this->info("Persisting details to database...");
        try {
            $declaration = $importer->import($normalized, $document);
            $document->update(['status' => 'parsed']);
            
            $this->newLine();
            $this->line("<options=bold;fg=green>SUCCESS:</> Candidate <fg=cyan>{$declaration->person->full_name}</> imported successfully!");
            $this->line(" - Party: {$normalized['election']['party']}");
            $this->line(" - Constituency: {$normalized['election']['constituency']}, {$normalized['election']['state']}");
            $this->line(" - Movable Assets (Self): ₹ " . number_format($declaration->movable_assets, 2));
            $this->line(" - Immovable Assets (Self): ₹ " . number_format($declaration->immovable_assets, 2));
            $this->line(" - Liabilities (Self): ₹ " . number_format($declaration->total_liabilities, 2));
            $this->line(" - Education: {$declaration->education}");
            $this->line(" - Criminal Cases count: {$declaration->criminal_cases_count}");
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Failed to import: " . $e->getMessage());
            Log::error("Manual URL import failed: " . $e->getMessage(), ['exception' => $e]);
            $document->update(['status' => 'failed']);
            return Command::FAILURE;
        }
    }
}
