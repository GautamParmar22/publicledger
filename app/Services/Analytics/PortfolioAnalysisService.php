<?php

namespace App\Services\Analytics;

use App\Models\Person;
use App\Models\SecurityHolding;

class PortfolioAnalysisService
{
    /**
     * Analyze a person's security holdings.
     *
     * @param Person $person
     * @return array
     */
    public function analyze(Person $person): array
    {
        // GP - 21-08-2026 code comment - Analyze securities portfolio of a politician
        
        $latestDeclaration = $person->declarations()->latest('id')->first();
        if (!$latestDeclaration) {
            return [
                'total_securities_value' => 0.0,
                'holdings_count' => 0,
                'holdings' => [],
                'concentration' => []
            ];
        }

        $holdings = SecurityHolding::with('security')
            ->where('declaration_id', $latestDeclaration->id)
            ->get();

        $totalValue = (float) $holdings->sum('declared_value');
        $holdingsCount = $holdings->count();

        $mappedHoldings = $holdings->map(function ($h) use ($totalValue) {
            $pct = $totalValue > 0 ? ($h->declared_value / $totalValue) * 100 : 0.0;
            return [
                'name' => $h->security->name,
                'security_type' => $h->security->security_type,
                'declared_value' => (float) $h->declared_value,
                'holder' => $h->holder_name ?: 'Self',
                'percentage' => round($pct, 2)
            ];
        })->sortByDesc('declared_value')->values()->toArray();

        // Calculate concentration
        $topHoldings = array_slice($mappedHoldings, 0, 3);
        $topHoldingsValue = array_sum(array_column($topHoldings, 'declared_value'));
        $topHoldingsPct = $totalValue > 0 ? ($topHoldingsValue / $totalValue) * 100 : 0.0;

        return [
            'total_securities_value' => $totalValue,
            'holdings_count' => $holdingsCount,
            'holdings' => $mappedHoldings,
            'concentration' => [
                'top_3_holdings_value' => $topHoldingsValue,
                'top_3_holdings_percentage' => round($topHoldingsPct, 2),
            ]
        ];
    }
}
