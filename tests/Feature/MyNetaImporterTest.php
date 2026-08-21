<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Declaration;
use App\Models\Election;
use App\Models\IncomeRecord;
use App\Models\Liability;
use App\Models\Person;
use App\Models\PoliticalParty;
use App\Models\Property;
use App\Models\Source;
use App\Models\SourceDocument;
use App\Models\DataChange;
use App\Services\DataSources\MyNeta\MyNetaParser;
use App\Services\DataSources\MyNeta\MyNetaNormalizer;
use App\Services\DataSources\MyNeta\MyNetaImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyNetaImporterTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test complete candidate import flow, idempotency, and change logging.
     */
    public function test_myneta_import_idempotency_and_change_detection(): void
    {
        // GP - 21-08-2026 code comment - Feature test for MyNeta data importer pipeline
        
        // 1. Setup Source and Document
        $source = Source::create([
            'name' => 'MyNeta',
            'slug' => 'myneta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        $fixturePath = base_path('tests/Fixtures/MyNeta/candidate-example.html');
        $html = file_get_contents($fixturePath);

        $document = SourceDocument::create([
            'source_id' => $source->id,
            'url' => 'https://myneta.info/Gujarat2024/candidate.php?candidate_id=233',
            'document_type' => 'html',
            'external_id' => '233',
            'title' => 'Amit Shah Profile',
            'status' => 'fetched'
        ]);

        // 2. Parse and Import
        $parser = new MyNetaParser();
        $normalizer = new MyNetaNormalizer();
        
        $parsed = $parser->parse($html);
        $normalized = $normalizer->normalize($parsed);

        /** @var MyNetaImporter $importer */
        $importer = app(MyNetaImporter::class);
        $declaration = $importer->import($normalized, $document);

        // 3. Verify Database Records
        $this->assertDatabaseHas('people', [
            'full_name' => 'Amit Anilchandra Shah',
            'person_type' => 'politician'
        ]);

        $this->assertDatabaseHas('declarations', [
            'person_id' => $declaration->person_id,
            'movable_assets' => 5350000.00,
            'immovable_assets' => 25000000.00,
            'total_liabilities' => 1200000.00
        ]);

        // 8 assets, 3 properties, 1 liability, 2 incomes
        $this->assertEquals(8, Asset::where('declaration_id', $declaration->id)->count());
        $this->assertEquals(3, Property::where('declaration_id', $declaration->id)->count());
        $this->assertEquals(1, Liability::where('declaration_id', $declaration->id)->count());
        $this->assertEquals(2, IncomeRecord::where('declaration_id', $declaration->id)->count());

        // 4. Verify Idempotency (Run Import Again)
        $declaration2 = $importer->import($normalized, $document);
        
        $this->assertEquals($declaration->id, $declaration2->id);
        $this->assertEquals(1, Person::count());
        $this->assertEquals(1, Declaration::count());
        $this->assertEquals(8, Asset::count());
        $this->assertEquals(3, Property::count());

        // 5. Verify Change Detection on Updates
        // Simulate a new declaration where properties value changed and a new asset is added
        $modifiedNormalized = $normalized;
        $modifiedNormalized['totals']['movable'] += 100000; // Add ₹1,00,000 vehicle
        $modifiedNormalized['assets'][] = [
            'category' => 'vehicle',
            'description' => 'Spouse Car',
            'value' => 100000.00,
            'ownership' => 'spouse',
            'holder' => 'Spouse',
            'raw' => '₹ 1,00,000'
        ];

        // Modify property value
        $modifiedNormalized['properties'][0]['value'] = 6000000.00; // Change from 50,00,000 to 60,00,000
        $modifiedNormalized['totals']['immovable'] += 1000000;

        $newElection = Election::create([
            'name' => 'Lok Sabha 2029',
            'year' => 2029,
            'election_type' => 'Lok Sabha'
        ]);

        $document2 = SourceDocument::create([
            'source_id' => $source->id,
            'url' => 'https://myneta.info/LokSabha2029/candidate.php?candidate_id=233',
            'document_type' => 'html',
            'external_id' => '233',
            'title' => 'Amit Shah Profile 2029',
            'status' => 'fetched'
        ]);

        // Mock document collection election
        $document2->metadata = ['election_id' => $newElection->id];

        // Run import for new declaration
        // Set the active election context to election2
        $modifiedNormalized['election']['name'] = 'Lok Sabha 2029';
        
        // Let's mock a temporary association of document to collection
        $declaration3 = $importer->import($modifiedNormalized, $document2);

        $this->assertEquals(2, Declaration::count());
        
        // Assert changes were detected and recorded
        // 1 asset added, 1 asset value changed, 1 property value changed
        $this->assertDatabaseHas('data_changes', [
            'person_id' => $declaration->person_id,
            'change_type' => 'asset_added'
        ]);
        
        $this->assertDatabaseHas('data_changes', [
            'person_id' => $declaration->person_id,
            'change_type' => 'property_value_changed'
        ]);
    }
}
