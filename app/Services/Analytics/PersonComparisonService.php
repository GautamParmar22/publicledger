<?php

namespace App\Services\Analytics;

use App\Models\Person;

class PersonComparisonService
{
    /**
     * Compare multiple politicians side by side.
     *
     * @param array $personIds
     * @return array
     */
    public function compare(array $personIds): array
    {
        // GP - 21-08-2026 code comment - Compare multiple public figures side-by-side
        
        $people = Person::whereIn('id', $personIds)->get();
        $comparison = [];

        foreach ($people as $person) {
            $latestDeclaration = $person->declarations()->with(['election'])->latest('id')->first();
            $position = $person->positions()->latest('id')->first();

            $comparison[] = [
                'id' => $person->id,
                'name' => $person->full_name,
                'party' => $position && $position->party ? $position->party->name : 'N/A',
                'constituency' => $position && $position->constituency ? $position->constituency->name : 'N/A',
                'state' => $position && $position->state ? $position->state->name : 'N/A',
                'age' => $person->metadata['age'] ?? 'N/A',
                'education' => $latestDeclaration ? $latestDeclaration->education : 'N/A',
                'criminal_cases' => $latestDeclaration ? $latestDeclaration->criminal_cases_count : 0,
                'movable_assets' => $latestDeclaration ? (float) $latestDeclaration->movable_assets : 0.0,
                'immovable_assets' => $latestDeclaration ? (float) $latestDeclaration->immovable_assets : 0.0,
                'total_assets' => $latestDeclaration ? (float) $latestDeclaration->total_assets : 0.0,
                'total_liabilities' => $latestDeclaration ? (float) $latestDeclaration->total_liabilities : 0.0,
                'election_year' => $latestDeclaration && $latestDeclaration->election ? $latestDeclaration->election->year : 'N/A'
            ];
        }

        return $comparison;
    }
}
