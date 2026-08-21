<?php

namespace App\Livewire;

use App\Models\Person;
use App\Services\Analytics\AssetAnalysisService;
use App\Services\Analytics\PortfolioAnalysisService;
use App\Services\Analytics\PropertyAnalysisService;
use Livewire\Component;

class PersonShow extends Component
{
    public int $personId;
    public string $activeTab = 'overview';

    public function mount(int $id): void
    {
        // GP - 21-08-2026 code comment - Mount candidate ID parameter
        $this->personId = $id;
    }

    /**
     * Render the detailed politician profile page.
     */
    public function render(
        AssetAnalysisService $assetService,
        PortfolioAnalysisService $portfolioService,
        PropertyAnalysisService $propertyService
    ) {
        // GP - 21-08-2026 code comment - Render candidate detailed analysis tabs
        
        $person = Person::with(['declarations.election', 'positions.party', 'positions.constituency', 'positions.state', 'changes.document'])->findOrFail($this->personId);

        $assetAnalysis = $assetService->analyze($person);
        $portfolioAnalysis = $portfolioService->analyze($person);
        $propertyAnalysis = $propertyService->analyze($person);

        // Fetch latest declaration
        $latestDeclaration = $person->declarations()->latest('id')->first();
        $position = $person->positions()->latest('id')->first();

        $movableAssets = $latestDeclaration ? $latestDeclaration->assets()->latest()->get() : collect();
        $immovableProperties = $latestDeclaration ? $latestDeclaration->properties()->latest()->get() : collect();
        $liabilities = $latestDeclaration ? $latestDeclaration->liabilities()->latest()->get() : collect();

        return view('livewire.person-show', [
            'person' => $person,
            'latestDeclaration' => $latestDeclaration,
            'position' => $position,
            'movableAssets' => $movableAssets,
            'immovableProperties' => $immovableProperties,
            'liabilities' => $liabilities,
            'assets' => $assetAnalysis,
            'portfolio' => $portfolioAnalysis,
            'properties' => $propertyAnalysis,
            'changes' => $person->changes
        ]);
    }
}
