<?php

namespace App\Services\DataSources\MyNeta;

use App\Models\Asset;
use App\Models\Constituency;
use App\Models\Declaration;
use App\Models\Election;
use App\Models\IncomeRecord;
use App\Models\Liability;
use App\Models\Person;
use App\Models\PoliticalParty;
use App\Models\PoliticalPosition;
use App\Models\Property;
use App\Models\Security;
use App\Models\SecurityHolding;
use App\Models\State;
use App\Models\SourceDocument;
use App\Services\Pricing\ChangeDetectionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MyNetaImporter
{
    protected ChangeDetectionService $changeDetector;

    public function __construct(ChangeDetectionService $changeDetector)
    {
        // GP - 21-08-2026 code comment - Construct MyNeta importer
        $this->changeDetector = $changeDetector;
    }

    /**
     * Import normalized candidate data.
     *
     * @param array $normalized
     * @param SourceDocument $document
     * @return Declaration
     * @throws \InvalidArgumentException
     */
    public function import(array $normalized, SourceDocument $document): Declaration
    {
        // GP - 21-08-2026 code comment - Run import inside transactional block for atomic consistency
        
        if (empty($normalized['candidate']['full_name'])) {
            throw new \InvalidArgumentException("Candidate full name is required for importing.");
        }

        return DB::transaction(function () use ($normalized, $document) {
            
            // 1. Resolve State
            $stateName = $normalized['election']['state'] ?: 'Default State';
            $state = State::firstOrCreate(
                ['name' => $stateName],
                ['code' => strtoupper(substr($stateName, 0, 3))]
            );

            // 2. Resolve Constituency
            $constituencyName = $normalized['election']['constituency'] ?: 'Default Constituency';
            $constituency = Constituency::firstOrCreate([
                'state_id' => $state->id,
                'name' => $constituencyName,
                'constituency_type' => 'Legislative Assembly' // default, can be parsed from collection context
            ]);

            // 3. Resolve Political Party
            $partyName = $normalized['election']['party'] ?: 'Independent';
            $party = PoliticalParty::firstOrCreate([
                'name' => $partyName
            ], [
                'abbreviation' => strtoupper(substr($partyName, 0, 4)),
                'state_id' => $state->id
            ]);

            // 4. Resolve Person (Politician profile)
            // First look for matching person using previous declarations from the same source external_id
            $person = null;
            $externalId = $document->external_id;

            if ($externalId) {
                $prevDec = Declaration::where('source_id', $document->source_id)
                    ->whereHas('document', function ($q) use ($externalId) {
                        $q->where('external_id', $externalId);
                    })
                    ->first();
                if ($prevDec) {
                    $person = $prevDec->person;
                }
            }

            // Fallback: match name and father's name (common spelling deduplication)
            if (!$person) {
                $fullName = $normalized['candidate']['full_name'];
                $fatherName = $normalized['candidate']['father_name'];
                
                $personQuery = Person::where('full_name', 'ilike', $fullName);
                if (!empty($fatherName)) {
                    $personQuery->where('metadata->father_name', $fatherName);
                }
                $person = $personQuery->first();
            }

            // Create new if not found
            if (!$person) {
                $person = Person::create([
                    'uuid' => (string) Str::uuid(),
                    'full_name' => $normalized['candidate']['full_name'],
                    'first_name' => $normalized['candidate']['first_name'] ?? null,
                    'middle_name' => $normalized['candidate']['middle_name'] ?? null,
                    'last_name' => $normalized['candidate']['last_name'] ?? null,
                    'person_type' => 'politician',
                    'gender' => $normalized['candidate']['gender'] ?? null,
                    'status' => 'active',
                    'metadata' => [
                        'father_name' => $normalized['candidate']['father_name'] ?? '',
                        'education' => $normalized['candidate']['education'] ?? ''
                    ]
                ]);
                Log::info("Created new person profile: {$person->full_name}");
            } else {
                // Update profile details
                $updateData = [
                    'metadata' => array_merge($person->metadata ?? [], [
                        'father_name' => $normalized['candidate']['father_name'] ?? $person->metadata['father_name'] ?? '',
                        'education' => $normalized['candidate']['education'] ?? $person->metadata['education'] ?? ''
                    ])
                ];

                if (!empty($normalized['candidate']['full_name']) && !str_contains(strtolower($normalized['candidate']['full_name']), 'lok sabha')) {
                    $updateData['full_name'] = $normalized['candidate']['full_name'];
                }

                $person->update($updateData);
            }

            // 5. Resolve Election
            $year = date('Y');
            if ($document->collection && $document->collection->election) {
                $election = $document->collection->election;
            } else {
                $electionName = $normalized['election']['name'] ?: 'General Election';
                $election = Election::firstOrCreate([
                    'name' => $electionName,
                    'year' => $year
                ], [
                    'election_type' => 'State Assembly',
                    'state_id' => $state->id
                ]);
            }

            // Find existing declaration of same type and election to prevent duplicates
            $declaration = Declaration::where('person_id', $person->id)
                ->where('election_id', $election->id)
                ->where('declaration_type', 'election_affidavit')
                ->first();

            $isNewDeclaration = false;
            if (!$declaration) {
                $isNewDeclaration = true;
                $declaration = new Declaration();
            }

            // Populate Declaration details
            $declaration->fill([
                'person_id' => $person->id,
                'election_id' => $election->id,
                'source_id' => $document->source_id,
                'source_document_id' => $document->id,
                'declaration_type' => 'election_affidavit',
                'filing_date' => $election->poll_date,
                'total_assets' => ($normalized['totals']['movable'] ?? 0) + ($normalized['totals']['immovable'] ?? 0),
                'movable_assets' => $normalized['totals']['movable'] ?? 0,
                'immovable_assets' => $normalized['totals']['immovable'] ?? 0,
                'total_liabilities' => $normalized['totals']['liabilities'] ?? 0,
                'criminal_cases_count' => $normalized['election']['criminal_cases'] ?? 0,
                'education' => $normalized['candidate']['education'] ?? '',
                'raw_payload' => $normalized,
                'parser_version' => $document->parser_version ?? '1.0'
            ]);
            $declaration->save();

            // Clear old child lists under this declaration for clean rewrite
            Asset::where('declaration_id', $declaration->id)->delete();
            Property::where('declaration_id', $declaration->id)->delete();
            SecurityHolding::where('declaration_id', $declaration->id)->delete();
            Liability::where('declaration_id', $declaration->id)->delete();
            IncomeRecord::where('declaration_id', $declaration->id)->delete();

            // 6. Save Assets
            foreach ($normalized['assets'] ?? [] as $assetData) {
                Asset::create([
                    'declaration_id' => $declaration->id,
                    'person_id' => $person->id,
                    'asset_type' => 'movable',
                    'asset_category' => $assetData['category'],
                    'description' => $assetData['description'],
                    'declared_value' => $assetData['value'],
                    'ownership_type' => $assetData['ownership'],
                    'holder_name' => $assetData['holder'],
                    'source_document_id' => $document->id,
                    'metadata' => ['raw' => $assetData['raw']]
                ]);
            }

            // 7. Save Properties (Immovable)
            foreach ($normalized['properties'] ?? [] as $propData) {
                Property::create([
                    'declaration_id' => $declaration->id,
                    'person_id' => $person->id,
                    'property_type' => $propData['type'],
                    'ownership_type' => $propData['ownership'],
                    'description' => $propData['description'],
                    'declared_value' => $propData['value'],
                    'state_id' => $state->id,
                    'source_document_id' => $document->id,
                    'metadata' => ['raw' => $propData['raw']]
                ]);
            }

            // 8. Save Securities & Holdings
            foreach ($normalized['assets'] ?? [] as $assetData) {
                if (($assetData['category'] ?? '') === 'security') {
                    // GP - 21-08-2026 code comment - Map movable security assets into security holdings table
                    $rawText = $assetData['raw'] ?? '';
                    $secName = $assetData['description'] ?? 'Bonds, Debentures and Shares';
                    
                    if (str_contains(strtolower($rawText), 'reliance')) {
                        $secName = 'Reliance Industries Ltd';
                    } elseif (str_contains(strtolower($rawText), 'canara')) {
                        $secName = 'Canara Robeco Mutual Fund';
                    } elseif (str_contains(strtolower($rawText), 'idbi')) {
                        $secName = 'IDBI Bank Bond / Debenture';
                    }

                    $security = Security::firstOrCreate(
                        ['name' => $secName],
                        ['security_type' => 'equity', 'issuer_name' => $secName]
                    );

                    SecurityHolding::create([
                        'declaration_id' => $declaration->id,
                        'person_id' => $person->id,
                        'security_id' => $security->id,
                        'declared_value' => $assetData['value'],
                        'ownership_type' => $assetData['ownership'],
                        'holder_name' => $assetData['holder'],
                        'source_document_id' => $document->id,
                        'metadata' => ['raw' => $assetData['raw']]
                    ]);
                }
            }

            // 9. Save Liabilities
            foreach ($normalized['liabilities'] ?? [] as $liabData) {
                Liability::create([
                    'declaration_id' => $declaration->id,
                    'person_id' => $person->id,
                    'liability_type' => $liabData['type'],
                    'institution' => $liabData['institution'],
                    'description' => $liabData['description'],
                    'outstanding_amount' => $liabData['value'],
                    'source_document_id' => $document->id,
                    'metadata' => ['raw' => $liabData['raw']]
                ]);
            }

            // 10. Save Incomes
            foreach ($normalized['income'] ?? [] as $incData) {
                IncomeRecord::create([
                    'declaration_id' => $declaration->id,
                    'person_id' => $person->id,
                    'income_type' => $incData['type'],
                    'financial_year' => $incData['fy'],
                    'amount' => $incData['amount'],
                    'source_document_id' => $document->id,
                    'metadata' => ['raw' => $incData['raw']]
                ]);
            }

            // 11. Add/Update Political Position track
            PoliticalPosition::updateOrCreate([
                'person_id' => $person->id,
                'state_id' => $state->id,
                'constituency_id' => $constituency->id,
                'position' => 'Candidate'
            ], [
                'party_id' => $party->id,
                'source_document_id' => $document->id
            ]);

            // 12. Run Change Detection if there's a previous declaration
            $previousDeclaration = Declaration::where('person_id', $person->id)
                ->where('id', '!=', $declaration->id)
                ->where('declaration_type', $declaration->declaration_type)
                ->latest('id')
                ->first();

            if ($previousDeclaration) {
                $this->changeDetector->detectDeclarationChanges($previousDeclaration, $declaration);
            }

            Log::info("Successfully imported declaration for {$person->full_name}");

            return $declaration;
        });
    }
}
