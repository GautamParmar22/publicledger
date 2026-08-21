<?php

namespace App\Services\Pricing;

use App\Models\Declaration;
use App\Models\DataChange;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ChangeDetectionService
{
    /**
     * Compare two declarations for a person and detect financial changes.
     */
    public function detectDeclarationChanges(Declaration $prev, Declaration $curr): void
    {
        // GP - 21-08-2026 code comment - Compare declarations and insert records into data_changes
        
        $detectedAt = Carbon::now();
        $sourceDocId = $curr->source_document_id;
        $personId = $curr->person_id;

        // 1. Compare Assets
        $prevAssets = $prev->assets()->get()->groupBy(fn($a) => $a->asset_category . '_' . $a->ownership_type);
        $currAssets = $curr->assets()->get()->groupBy(fn($a) => $a->asset_category . '_' . $a->ownership_type);

        // Assets added or changed
        foreach ($currAssets as $key => $currGroup) {
            $currAsset = $currGroup->first();
            $currVal = (float) $currGroup->sum('declared_value');

            if (!isset($prevAssets[$key])) {
                // Asset added
                DataChange::create([
                    'person_id' => $personId,
                    'declaration_id' => $curr->id,
                    'entity_type' => 'App\Models\Asset',
                    'entity_id' => $currAsset->id,
                    'change_type' => 'asset_added',
                    'old_value' => null,
                    'new_value' => ['value' => $currVal, 'category' => $currAsset->asset_category, 'owner' => $currAsset->ownership_type],
                    'severity' => 'medium',
                    'detected_at' => $detectedAt,
                    'source_document_id' => $sourceDocId
                ]);
            } else {
                $prevVal = (float) $prevAssets[$key]->sum('declared_value');
                if ($prevVal != $currVal) {
                    $diff = $currVal - $prevVal;
                    $severity = abs($diff) > 10000000 ? 'high' : 'medium'; // high severity for change > 1 Crore

                    DataChange::create([
                        'person_id' => $personId,
                        'declaration_id' => $curr->id,
                        'entity_type' => 'App\Models\Asset',
                        'entity_id' => $currAsset->id,
                        'change_type' => 'asset_value_changed',
                        'old_value' => ['value' => $prevVal],
                        'new_value' => ['value' => $currVal, 'difference' => $diff],
                        'severity' => $severity,
                        'detected_at' => $detectedAt,
                        'source_document_id' => $sourceDocId
                    ]);
                }
            }
        }

        // Assets removed
        foreach ($prevAssets as $key => $prevGroup) {
            if (!isset($currAssets[$key])) {
                $prevAsset = $prevGroup->first();
                $prevVal = (float) $prevGroup->sum('declared_value');

                DataChange::create([
                    'person_id' => $personId,
                    'declaration_id' => $curr->id,
                    'entity_type' => 'App\Models\Asset',
                    'entity_id' => $prevAsset->id,
                    'change_type' => 'asset_removed',
                    'old_value' => ['value' => $prevVal, 'category' => $prevAsset->asset_category, 'owner' => $prevAsset->ownership_type],
                    'new_value' => null,
                    'severity' => 'medium',
                    'detected_at' => $detectedAt,
                    'source_document_id' => $sourceDocId
                ]);
            }
        }

        // 2. Compare Properties
        $prevProps = $prev->properties()->get()->groupBy(fn($p) => $p->property_type . '_' . $p->ownership_type);
        $currProps = $curr->properties()->get()->groupBy(fn($p) => $p->property_type . '_' . $p->ownership_type);

        foreach ($currProps as $key => $currGroup) {
            $currProp = $currGroup->first();
            $currVal = (float) $currGroup->sum('declared_value');

            if (!isset($prevProps[$key])) {
                DataChange::create([
                    'person_id' => $personId,
                    'declaration_id' => $curr->id,
                    'entity_type' => 'App\Models\Property',
                    'entity_id' => $currProp->id,
                    'change_type' => 'property_added',
                    'old_value' => null,
                    'new_value' => ['value' => $currVal, 'type' => $currProp->property_type, 'owner' => $currProp->ownership_type],
                    'severity' => 'high', // property addition is high significance
                    'detected_at' => $detectedAt,
                    'source_document_id' => $sourceDocId
                ]);
            } else {
                $prevVal = (float) $prevProps[$key]->sum('declared_value');
                if ($prevVal != $currVal) {
                    $diff = $currVal - $prevVal;
                    DataChange::create([
                        'person_id' => $personId,
                        'declaration_id' => $curr->id,
                        'entity_type' => 'App\Models\Property',
                        'entity_id' => $currProp->id,
                        'change_type' => 'property_value_changed',
                        'old_value' => ['value' => $prevVal],
                        'new_value' => ['value' => $currVal, 'difference' => $diff],
                        'severity' => 'medium',
                        'detected_at' => $detectedAt,
                        'source_document_id' => $sourceDocId
                    ]);
                }
            }
        }

        // 3. Compare Liabilities
        $prevLiabs = (float) $prev->total_liabilities;
        $currLiabs = (float) $curr->total_liabilities;
        if ($prevLiabs != $currLiabs) {
            $diff = $currLiabs - $prevLiabs;
            DataChange::create([
                'person_id' => $personId,
                'declaration_id' => $curr->id,
                'entity_type' => 'App\Models\Declaration',
                'entity_id' => $curr->id,
                'change_type' => 'liability_changed',
                'old_value' => ['total_liabilities' => $prevLiabs],
                'new_value' => ['total_liabilities' => $currLiabs, 'difference' => $diff],
                'severity' => 'medium',
                'detected_at' => $detectedAt,
                'source_document_id' => $sourceDocId
            ]);
        }
    }
}
