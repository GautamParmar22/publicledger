<?php

namespace App\Services\Analytics;

use App\Models\Person;
use App\Models\Declaration;

class AssetAnalysisService
{
    /**
     * Analyze a person's assets allocation and historical growth.
     *
     * @param Person $person
     * @return array
     */
    public function analyze(Person $person): array
    {
        // GP - 21-08-2026 code comment - Analyze assets distribution and historical growth
        
        $declarations = $person->declarations()->with(['election', 'assets', 'properties'])->orderBy('filing_date', 'asc')->get();
        if ($declarations->isEmpty()) {
            return [
                'current' => [
                    'movable' => 0.0,
                    'immovable' => 0.0,
                    'total' => 0.0,
                    'allocation' => []
                ],
                'history' => []
            ];
        }

        $latest = $declarations->last();
        
        // Compute allocations for the latest declaration
        $movable = (float) $latest->movable_assets;
        $immovable = (float) $latest->immovable_assets;
        $total = $movable + $immovable;

        $allocation = [];
        $categories = $latest->assets->groupBy('asset_category');
        foreach ($categories as $cat => $group) {
            $val = (float) $group->sum('declared_value');
            $pct = $total > 0 ? ($val / $total) * 100 : 0.0;
            $allocation[$cat] = [
                'value' => $val,
                'percentage' => round($pct, 2)
            ];
        }

        // Add properties allocation
        $propVal = (float) $latest->properties->sum('declared_value');
        $propPct = $total > 0 ? ($propVal / $total) * 100 : 0.0;
        $allocation['immovable_properties'] = [
            'value' => $propVal,
            'percentage' => round($propPct, 2)
        ];

        // Format historical timeline growth
        $history = $declarations->map(function (Declaration $dec) {
            return [
                'declaration_id' => $dec->id,
                'year' => $dec->election ? $dec->election->year : ($dec->filing_date ? $dec->filing_date->year : date('Y')),
                'election' => $dec->election ? $dec->election->name : 'Declaration',
                'movable' => (float) $dec->movable_assets,
                'immovable' => (float) $dec->immovable_assets,
                'total' => (float) ($dec->movable_assets + $dec->immovable_assets)
            ];
        })->toArray();

        return [
            'current' => [
                'movable' => $movable,
                'immovable' => $immovable,
                'total' => $total,
                'allocation' => $allocation
            ],
            'history' => $history
        ];
    }
}
