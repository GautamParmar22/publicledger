<?php

namespace App\Services\Analytics;

use App\Models\Person;
use App\Models\Property;

class PropertyAnalysisService
{
    /**
     * Analyze a person's immovable properties.
     *
     * @param Person $person
     * @return array
     */
    public function analyze(Person $person): array
    {
        // GP - 21-08-2026 code comment - Analyze properties portfolio of a politician
        
        $latestDeclaration = $person->declarations()->latest('id')->first();
        if (!$latestDeclaration) {
            return [
                'total_properties_value' => 0.0,
                'properties_count' => 0,
                'categories' => [],
                'properties' => []
            ];
        }

        $properties = Property::where('declaration_id', $latestDeclaration->id)->get();
        $totalValue = (float) $properties->sum('declared_value');
        $count = $properties->count();

        $byType = $properties->groupBy('property_type')->map(function ($group, $type) {
            return [
                'count' => $group->count(),
                'value' => (float) $group->sum('declared_value'),
            ];
        })->toArray();

        $mappedProperties = $properties->map(function ($p) {
            return [
                'type' => $p->property_type,
                'description' => $p->description,
                'value' => (float) $p->declared_value,
                'owner' => $p->ownership_type ?: 'Self',
                'village' => $p->village,
                'city' => $p->city,
                'district' => $p->district
            ];
        })->sortByDesc('value')->values()->toArray();

        return [
            'total_properties_value' => $totalValue,
            'properties_count' => $count,
            'categories' => $byType,
            'properties' => $mappedProperties
        ];
    }
}
