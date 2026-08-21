<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\Person;
use App\Models\Property;
use App\Models\Security;
use App\Models\SecurityHolding;
use App\Services\Analytics\PortfolioAnalysisService;
use Livewire\Component;

class PortfolioManager extends Component
{
    public ?int $personId = null;
    public ?int $securityId = null;
    public string $categoryFilter = 'all'; // 'all', 'equity', 'bank_deposit', 'insurance', 'property'
    public array $selectedCompareIds = [];

    protected $queryString = [
        'personId' => ['except' => null, 'as' => 'person_id'],
        'securityId' => ['except' => null, 'as' => 'security_id'],
        'categoryFilter' => ['except' => 'all', 'as' => 'category'],
    ];

    public function mount(): void
    {
        // GP - 21-08-2026 code comment - Initialize portfolio manager defaults
        if ($this->personId) {
            $this->selectedCompareIds[] = $this->personId;
        }
    }

    /**
     * Set specific security filter directly.
     */
    public function selectSecurity(?int $id): void
    {
        // GP - 21-08-2026 code comment - Filter portfolio views by selected security ID
        $this->securityId = $id;
    }

    /**
     * Reset all active filters.
     */
    public function resetFilters(): void
    {
        // GP - 21-08-2026 code comment - Reset all active portfolio filter dropdowns
        $this->personId = null;
        $this->securityId = null;
        $this->categoryFilter = 'all';
    }

    public function render(PortfolioAnalysisService $portfolioService)
    {
        // GP - 21-08-2026 code comment - Render dedicated portfolio, investments and stock similarity analysis
        
        $people = Person::orderBy('full_name')->get();
        $allSecurities = Security::has('holdings')->withCount('holdings')->orderBy('name')->get();

        // 1. Overall Portfolio Aggregate Metrics
        $totalSecuritiesValue = (float) SecurityHolding::sum('declared_value');
        $totalBankDepositValue = (float) Asset::where('asset_category', 'bank_deposit')->sum('declared_value');
        $totalInsuranceValue = (float) Asset::whereIn('asset_category', ['insurance', 'pension'])->sum('declared_value');
        $totalPropertyValue = (float) Property::sum('declared_value');

        // 2. Query Detailed Assets based on filter
        $assetQuery = Asset::with(['person', 'declaration']);
        if ($this->personId) {
            $assetQuery->where('person_id', $this->personId);
        }
        if ($this->categoryFilter !== 'all') {
            $assetQuery->where('asset_category', $this->categoryFilter);
        }
        $assetsList = $assetQuery->latest()->take(25)->get();

        // 3. Query Property Holdings
        $propertyQuery = Property::with(['person', 'declaration']);
        if ($this->personId) {
            $propertyQuery->where('person_id', $this->personId);
        }
        $propertiesList = $propertyQuery->latest()->take(25)->get();

        // 4. Query Securities & Equities Holdings (Filterable by candidate AND/OR security)
        $securitiesQuery = SecurityHolding::with(['person', 'security', 'declaration']);
        if ($this->personId) {
            $securitiesQuery->where('person_id', $this->personId);
        }
        if ($this->securityId) {
            $securitiesQuery->where('security_id', $this->securityId);
        }
        $securitiesList = $securitiesQuery->latest()->get();

        // Selected security object details
        $selectedSecurityObj = $this->securityId ? Security::with(['holdings.person', 'holdings.declaration'])->find($this->securityId) : null;

        // 5. Multi-Person Stock & Property Similarity Overlap Analysis
        $overlapAnalysis = $this->calculateOverlapAnalysis();

        return view('livewire.portfolio-manager', [
            'people' => $people,
            'allSecurities' => $allSecurities,
            'selectedSecurityObj' => $selectedSecurityObj,
            'totalSecuritiesValue' => $totalSecuritiesValue,
            'totalBankDepositValue' => $totalBankDepositValue,
            'totalInsuranceValue' => $totalInsuranceValue,
            'totalPropertyValue' => $totalPropertyValue,
            'assetsList' => $assetsList,
            'propertiesList' => $propertiesList,
            'securitiesList' => $securitiesList,
            'overlapAnalysis' => $overlapAnalysis,
        ]);
    }

    /**
     * Compute shared stock holdings and property location overlap across candidates.
     */
    protected function calculateOverlapAnalysis(): array
    {
        // GP - 21-08-2026 code comment - Calculate stock holdings and property similarity overlap matrix
        
        // Find securities held by multiple candidates
        $sharedSecurities = SecurityHolding::with(['security', 'person'])
            ->select('security_id')
            ->groupBy('security_id')
            ->havingRaw('COUNT(DISTINCT person_id) > 1')
            ->pluck('security_id')
            ->toArray();

        $sharedSecuritiesHoldings = SecurityHolding::with(['security', 'person'])
            ->whereIn('security_id', $sharedSecurities)
            ->get()
            ->groupBy('security_id');

        // Find property cities/districts where multiple candidates own real estate
        $sharedCities = Property::with('person')
            ->select('city')
            ->whereNotNull('city')
            ->groupBy('city')
            ->havingRaw('COUNT(DISTINCT person_id) > 1')
            ->pluck('city')
            ->toArray();

        $sharedPropertiesList = Property::with('person')
            ->whereIn('city', $sharedCities)
            ->get()
            ->groupBy('city');

        return [
            'shared_securities' => $sharedSecuritiesHoldings,
            'shared_properties' => $sharedPropertiesList,
        ];
    }
}
