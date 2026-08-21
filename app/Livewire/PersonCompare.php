<?php

namespace App\Livewire;

use App\Models\Person;
use App\Services\Analytics\PersonComparisonService;
use Livewire\Component;

class PersonCompare extends Component
{
    public ?int $person1Id = null;
    public ?int $person2Id = null;

    protected $queryString = [
        'person1Id' => ['except' => null, 'as' => 'person1'],
        'person2Id' => ['except' => null, 'as' => 'person2'],
    ];

    public function mount(): void
    {
        // GP - 21-08-2026 code comment - Initialize default candidate selection if available
        if (!$this->person1Id) {
            $first = Person::first();
            $this->person1Id = $first?->id;
        }

        if (!$this->person2Id) {
            $second = Person::where('id', '!=', $this->person1Id)->first();
            $this->person2Id = $second?->id;
        }
    }

    /**
     * Render the comparison screen.
     */
    public function render(PersonComparisonService $comparisonService)
    {
        // GP - 21-08-2026 code comment - Render side-by-side candidate comparison matrix
        
        $allPeople = Person::orderBy('full_name')->get();

        $comparisonData = null;
        if ($this->person1Id && $this->person2Id) {
            $comparisonData = $comparisonService->compare([$this->person1Id, $this->person2Id]);
        }

        return view('livewire.person-compare', [
            'allPeople' => $allPeople,
            'comparison' => $comparisonData
        ]);
    }
}
