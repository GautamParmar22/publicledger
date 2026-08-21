<?php

namespace App\Services\DataSources\MyNeta;

use App\Services\DataSources\Contracts\SourceNormalizerInterface;

class MyNetaNormalizer implements SourceNormalizerInterface
{
    /**
     * Normalize the parsed MyNeta data array.
     */
    public function normalize(array $parsedData): array
    {
        // GP - 21-08-2026 code comment - Normalize parsed MyNeta data structure
        
        $normalized = [
            'candidate' => [
                'full_name' => $parsedData['candidate_name'] ?? '',
                'father_name' => $parsedData['father_name'] ?? '',
                'age' => $parsedData['age'] ?? null,
                'education' => $parsedData['education'] ?? '',
                'gender' => null, // not directly available on some pages
            ],
            'election' => [
                'name' => ($parsedData['constituency'] ?? '') . ' Election',
                'constituency' => $parsedData['constituency'] ?? '',
                'state' => $parsedData['state'] ?? '',
                'party' => $parsedData['party'] ?? '',
                'criminal_cases' => (int) ($parsedData['criminal_cases'] ?? 0),
            ],
            'assets' => [],
            'properties' => [],
            'securities' => [],
            'liabilities' => [],
            'income' => [],
            'totals' => $parsedData['totals'] ?? [
                'movable' => 0.0,
                'immovable' => 0.0,
                'liabilities' => 0.0
            ]
        ];

        // Format name parts
        $nameParts = explode(' ', $normalized['candidate']['full_name']);
        if (count($nameParts) > 0) {
            $normalized['candidate']['first_name'] = $nameParts[0];
            if (count($nameParts) === 2) {
                $normalized['candidate']['last_name'] = $nameParts[1];
            } elseif (count($nameParts) > 2) {
                $normalized['candidate']['middle_name'] = implode(' ', array_slice($nameParts, 1, -1));
                $normalized['candidate']['last_name'] = end($nameParts);
            }
        }

        // Movable assets normalization
        foreach ($parsedData['movable_assets'] ?? [] as $asset) {
            if ($asset['category'] === 'security') {
                // If it is a security (shares/mutual funds), normalize as securities holding
                $normalized['securities'][] = [
                    'name' => $asset['description'],
                    'value' => $asset['value'],
                    'ownership' => $asset['ownership'],
                    'holder' => $asset['holder_name'] ?? ucfirst($asset['ownership']),
                    'raw' => $asset['raw_text']
                ];
            } else {
                $normalized['assets'][] = [
                    'category' => $asset['category'],
                    'description' => $asset['description'],
                    'value' => $asset['value'],
                    'ownership' => $asset['ownership'],
                    'holder' => $asset['holder_name'] ?? ucfirst($asset['ownership']),
                    'raw' => $asset['raw_text']
                ];
            }
        }

        // Immovable properties normalization
        foreach ($parsedData['immovable_assets'] ?? [] as $prop) {
            $normalized['properties'][] = [
                'type' => $prop['category'] === 'other_movable' ? 'other_immovable' : $prop['category'],
                'description' => $prop['description'],
                'value' => $prop['value'],
                'ownership' => $prop['ownership'],
                'holder' => $prop['holder_name'] ?? ucfirst($prop['ownership']),
                'raw' => $prop['raw_text']
            ];
        }

        // Liabilities normalization
        foreach ($parsedData['liabilities'] ?? [] as $debt) {
            $normalized['liabilities'][] = [
                'type' => $debt['liability_type'],
                'institution' => $debt['institution'],
                'description' => $debt['description'],
                'value' => $debt['value'],
                'ownership' => $debt['ownership'],
                'raw' => $debt['raw_text']
            ];
        }

        // Income records normalization
        foreach ($parsedData['income_records'] ?? [] as $inc) {
            $normalized['income'][] = [
                'type' => $inc['income_type'],
                'fy' => $inc['financial_year'],
                'amount' => $inc['amount'],
                'ownership' => $inc['ownership'],
                'raw' => $inc['raw_text']
            ];
        }

        return $normalized;
    }
}
