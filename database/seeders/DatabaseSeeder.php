<?php

namespace Database\Seeders;

use App\Models\AlertDestination;
use App\Models\AlertRule;
use App\Models\Asset;
use App\Models\Constituency;
use App\Models\DataChange;
use App\Models\Declaration;
use App\Models\Election;
use App\Models\Liability;
use App\Models\Person;
use App\Models\PoliticalParty;
use App\Models\PoliticalPosition;
use App\Models\Property;
use App\Models\Security;
use App\Models\SecurityHolding;
use App\Models\Source;
use App\Models\SourceCollection;
use App\Models\SourceDocument;
use App\Models\State;
use App\Models\User;
use App\Models\WatchlistItem;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the political intelligence database.
     */
    public function run(): void
    {
        // GP - 21-08-2026 code comment - Seed political intelligence platform workspaces, politicians, affidavits, and change audits
        
        // 1. Create Users (firstOrCreate for idempotency)
        $owner = User::firstOrCreate([
            'email' => 'gautam@parextech.com'
        ], [
            'name' => 'Gautam Parmar',
            'password' => bcrypt('123456'),
        ]);

        $member1 = User::firstOrCreate([
            'email' => 'yash@parextech.com'
        ], [
            'name' => 'Yash Bodar',
            'password' => bcrypt('123456'),
        ]);

        $member2 = User::firstOrCreate([
            'email' => 'michael@publicledger.com'
        ], [
            'name' => 'Michael Biehn',
            'password' => bcrypt('password123'),
        ]);

        // 2. Create Workspace
        $workspace = Workspace::firstOrCreate([
            'slug' => 'publicledger-hq'
        ], [
            'name' => 'PublicLedger HQ',
            'owner_id' => $owner->id,
            'timezone' => 'UTC'
        ]);

        // Attach workspace users if not attached
        if (!$workspace->users()->where('users.id', $owner->id)->exists()) {
            $workspace->users()->attach($owner->id, ['role' => 'owner']);
        }
        if (!$workspace->users()->where('users.id', $member1->id)->exists()) {
            $workspace->users()->attach($member1->id, ['role' => 'admin']);
        }
        if (!$workspace->users()->where('users.id', $member2->id)->exists()) {
            $workspace->users()->attach($member2->id, ['role' => 'member']);
        }

        // 3. Alert Rules
        AlertRule::firstOrCreate([
            'workspace_id' => $workspace->id,
            'name' => 'Notify on Asset Additions'
        ], [
            'change_types' => ['asset_added', 'property_added'],
            'minimum_percentage_change' => 0.00,
            'channels' => ['email', 'slack'],
            'enabled' => true
        ]);

        AlertRule::firstOrCreate([
            'workspace_id' => $workspace->id,
            'name' => 'Notify on Revaluations (> 20% Shift)'
        ], [
            'change_types' => ['asset_value_changed', 'property_value_changed'],
            'minimum_percentage_change' => 20.00,
            'channels' => ['email'],
            'enabled' => true
        ]);

        AlertDestination::firstOrCreate([
            'workspace_id' => $workspace->id,
            'name' => 'Owner Primary Email'
        ], [
            'type' => 'email',
            'configuration' => ['email_address' => 'gautam@parextech.com'],
            'enabled' => true,
            'verified_at' => now()
        ]);

        // 4. Data Source & Collections
        $source = Source::firstOrCreate([
            'slug' => 'myneta'
        ], [
            'name' => 'MyNeta',
            'source_type' => 'myneta',
            'base_url' => 'https://myneta.info',
            'is_official' => false,
            'is_active' => true
        ]);

        $colGujarat = SourceCollection::firstOrCreate([
            'source_id' => $source->id,
            'name' => 'Gujarat Assembly Elections 2024'
        ], [
            'collection_type' => 'index_page',
            'index_url' => 'https://myneta.info/Gujarat2024/index.php?action=show_candidates&constituency_id=45',
            'status' => 'completed',
            'last_crawled_at' => now()
        ]);

        $colLokSabha = SourceCollection::firstOrCreate([
            'source_id' => $source->id,
            'name' => 'Lok Sabha Elections 2024'
        ], [
            'collection_type' => 'index_page',
            'index_url' => 'https://myneta.info/LokSabha2024/index.php?action=show_candidates&constituency_id=12',
            'status' => 'completed',
            'last_crawled_at' => now()
        ]);

        // 5. Geographies & Parties
        $stateGujarat = State::firstOrCreate(['name' => 'GUJARAT'], ['code' => 'GJ']);
        $stateUP = State::firstOrCreate(['name' => 'UTTAR PRADESH'], ['code' => 'UP']);

        $constGandhinagar = Constituency::firstOrCreate([
            'state_id' => $stateGujarat->id,
            'name' => 'Gandhinagar'
        ], ['constituency_type' => 'lok_sabha', 'metadata' => ['district' => 'Gandhinagar']]);

        $constVaranasi = Constituency::firstOrCreate([
            'state_id' => $stateUP->id,
            'name' => 'Varanasi'
        ], ['constituency_type' => 'lok_sabha', 'metadata' => ['district' => 'Varanasi']]);

        $partyBJP = PoliticalParty::firstOrCreate(['name' => 'Bharatiya Janata Party (BJP)'], ['abbreviation' => 'BJP']);

        // 6. Elections
        $elec2024 = Election::firstOrCreate(['name' => 'Lok Sabha 2024'], ['year' => 2024, 'election_type' => 'Lok Sabha', 'state_id' => null]);
        $elec2019 = Election::firstOrCreate(['name' => 'Lok Sabha 2019'], ['year' => 2019, 'election_type' => 'Lok Sabha', 'state_id' => null]);

        // 7. Person 1: Amit Shah
        $person1 = Person::firstOrCreate([
            'full_name' => 'Amit Anilchandra Shah'
        ], [
            'uuid' => (string) Str::uuid(),
            'person_type' => 'politician',
            'metadata' => ['external_id' => '233', 'father_name' => 'Anilchandra Shah', 'age' => 59]
        ]);

        PoliticalPosition::firstOrCreate([
            'person_id' => $person1->id,
            'constituency_id' => $constGandhinagar->id
        ], [
            'state_id' => $stateGujarat->id,
            'party_id' => $partyBJP->id,
            'position' => 'Union Home Minister'
        ]);

        $doc1 = SourceDocument::firstOrCreate([
            'url' => 'https://myneta.info/Gujarat2024/candidate.php?candidate_id=233'
        ], [
            'source_id' => $source->id,
            'source_collection_id' => $colGujarat->id,
            'document_type' => 'html',
            'external_id' => '233',
            'title' => 'Amit Shah 2024 Affidavit',
            'status' => 'completed'
        ]);

        $dec1 = Declaration::firstOrCreate([
            'person_id' => $person1->id,
            'election_id' => $elec2024->id
        ], [
            'source_id' => $source->id,
            'source_document_id' => $doc1->id,
            'declaration_type' => 'election_affidavit',
            'filing_date' => '2024-04-18',
            'movable_assets' => 5350000.00,
            'immovable_assets' => 25000000.00,
            'total_assets' => 30350000.00,
            'total_liabilities' => 1200000.00,
            'criminal_cases_count' => 0,
            'education' => 'B.Sc 2nd Year (Biochemistry)'
        ]);

        // Assets for Dec 1
        Asset::firstOrCreate(['declaration_id' => $dec1->id, 'description' => 'Cash in hand'], [
            'person_id' => $person1->id,
            'asset_type' => 'movable',
            'asset_category' => 'cash',
            'declared_value' => 50000.00,
            'ownership_type' => 'self',
            'holder_name' => 'Self'
        ]);
        Asset::firstOrCreate(['declaration_id' => $dec1->id, 'description' => 'Bank Deposits SBI'], [
            'person_id' => $person1->id,
            'asset_type' => 'movable',
            'asset_category' => 'bank_deposit',
            'declared_value' => 2000000.00,
            'ownership_type' => 'self',
            'holder_name' => 'Self'
        ]);
        Asset::firstOrCreate(['declaration_id' => $dec1->id, 'description' => 'Motor Vehicle (SUV)'], [
            'person_id' => $person1->id,
            'asset_type' => 'movable',
            'asset_category' => 'vehicle',
            'declared_value' => 800000.00,
            'ownership_type' => 'self',
            'holder_name' => 'Self'
        ]);

        // Property for Dec 1
        Property::firstOrCreate(['declaration_id' => $dec1->id, 'description' => 'Agricultural Land in Mansa'], [
            'person_id' => $person1->id,
            'property_type' => 'agricultural_land',
            'declared_value' => 5000000.00,
            'ownership_type' => 'self',
            'city' => 'Mansa',
            'district' => 'Gandhinagar'
        ]);
        Property::firstOrCreate(['declaration_id' => $dec1->id, 'description' => 'Residential House in Ahmedabad'], [
            'person_id' => $person1->id,
            'property_type' => 'residential_building',
            'declared_value' => 20000000.00,
            'ownership_type' => 'self',
            'city' => 'Ahmedabad',
            'district' => 'Ahmedabad'
        ]);

        // Liability
        Liability::firstOrCreate(['declaration_id' => $dec1->id, 'institution' => 'SBI'], [
            'person_id' => $person1->id,
            'liability_type' => 'bank_loan',
            'description' => 'Home Loan',
            'outstanding_amount' => 1200000.00
        ]);

        // Securities
        $secReliance = Security::firstOrCreate(['name' => 'Reliance Industries Ltd'], ['security_type' => 'equity', 'symbol' => 'RELIANCE']);
        SecurityHolding::firstOrCreate(['declaration_id' => $dec1->id, 'security_id' => $secReliance->id], [
            'person_id' => $person1->id,
            'quantity' => 1000,
            'declared_value' => 2800000.00,
            'holder_name' => 'Self'
        ]);

        // 8. Person 2: Narendra Modi
        $person2 = Person::firstOrCreate([
            'full_name' => 'Narendra Damodardas Modi'
        ], [
            'uuid' => (string) Str::uuid(),
            'person_type' => 'politician',
            'metadata' => ['external_id' => '101', 'father_name' => 'Damodardas Modi', 'age' => 73]
        ]);

        PoliticalPosition::firstOrCreate([
            'person_id' => $person2->id,
            'constituency_id' => $constVaranasi->id
        ], [
            'state_id' => $stateUP->id,
            'party_id' => $partyBJP->id,
            'position' => 'Prime Minister of India'
        ]);

        $doc2 = SourceDocument::firstOrCreate([
            'url' => 'https://myneta.info/LokSabha2024/candidate.php?candidate_id=101'
        ], [
            'source_id' => $source->id,
            'source_collection_id' => $colLokSabha->id,
            'document_type' => 'html',
            'external_id' => '101',
            'title' => 'Narendra Modi 2024 Affidavit',
            'status' => 'completed'
        ]);

        $dec2 = Declaration::firstOrCreate([
            'person_id' => $person2->id,
            'election_id' => $elec2024->id
        ], [
            'source_id' => $source->id,
            'source_document_id' => $doc2->id,
            'declaration_type' => 'election_affidavit',
            'filing_date' => '2024-05-14',
            'movable_assets' => 30200000.00,
            'immovable_assets' => 0.00,
            'total_assets' => 30200000.00,
            'total_liabilities' => 0.00,
            'criminal_cases_count' => 0,
            'education' => 'M.A. (Political Science)'
        ]);

        Asset::firstOrCreate(['declaration_id' => $dec2->id, 'description' => 'SBI Fixed Deposit'], [
            'person_id' => $person2->id,
            'asset_type' => 'movable',
            'asset_category' => 'bank_deposit',
            'declared_value' => 28500000.00,
            'ownership_type' => 'self',
            'holder_name' => 'Self'
        ]);

        // 9. Add Watchlist Items for workspace
        WatchlistItem::firstOrCreate([
            'workspace_id' => $workspace->id,
            'person_id' => $person1->id
        ], [
            'created_by' => $owner->id
        ]);

        WatchlistItem::firstOrCreate([
            'workspace_id' => $workspace->id,
            'person_id' => $person2->id
        ], [
            'created_by' => $owner->id
        ]);

        // 10. Audit Change Log example
        DataChange::firstOrCreate([
            'person_id' => $person1->id,
            'declaration_id' => $dec1->id
        ], [
            'source_document_id' => $doc1->id,
            'entity_type' => 'property',
            'entity_id' => 1,
            'change_type' => 'property_added',
            'severity' => 'medium',
            'old_value' => null,
            'new_value' => ['type' => 'agricultural_land', 'value' => 5000000.00, 'owner' => 'Self'],
            'detected_at' => now()->subDays(2)
        ]);
    }
}
