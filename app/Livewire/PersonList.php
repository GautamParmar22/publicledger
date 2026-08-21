<?php

namespace App\Livewire;

use App\Models\Person;
use App\Models\PoliticalParty;
use App\Models\State;
use App\Models\WatchlistItem;
use App\Support\TenantContext;
use Livewire\Component;
use Livewire\WithPagination;

class PersonList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $typeFilter = 'all';
    public string $partyFilter = '';
    public string $stateFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'typeFilter' => ['except' => 'all'],
        'partyFilter' => ['except' => ''],
        'stateFilter' => ['except' => '']
    ];

    /**
     * Reset pagination when search changes.
     */
    public function updatingSearch(): void
    {
        // GP - 21-08-2026 code comment - Reset page indicator when search query updates
        $this->resetPage();
    }

    /**
     * Toggle watch/unwatch politician in workspace.
     */
    public function toggleWatch(int $personId): void
    {
        // GP - 21-08-2026 code comment - Watch or unwatch a person in the workspace
        
        $workspaceId = TenantContext::getWorkspaceId();
        
        $item = WatchlistItem::where('workspace_id', $workspaceId)
            ->where('person_id', $personId)
            ->first();

        if ($item) {
            $item->delete();
            session()->flash('info', 'Removed politician from watchlist.');
        } else {
            WatchlistItem::create([
                'workspace_id' => $workspaceId,
                'person_id' => $personId,
                'created_by' => auth()->id()
            ]);
            session()->flash('success', 'Added politician to watchlist!');
        }
    }

    /**
     * Render the component view.
     */
    public function render()
    {
        // GP - 21-08-2026 code comment - Query candidates applying directory filters
        
        $workspaceId = TenantContext::getWorkspaceId();
        $query = Person::query();

        if (!empty($this->search)) {
            $query->where('full_name', 'ilike', '%' . $this->search . '%');
        }

        if (!empty($this->partyFilter)) {
            $query->whereHas('positions', function ($q) {
                $q->where('party_id', $this->partyFilter);
            });
        }

        if (!empty($this->stateFilter)) {
            $query->whereHas('positions', function ($q) {
                $q->where('state_id', $this->stateFilter);
            });
        }

        $people = $query->with(['declarations', 'positions.party', 'positions.constituency', 'positions.state', 'watchlists' => function ($q) use ($workspaceId) {
            $q->where('workspace_id', $workspaceId);
        }])->latest()->paginate(10);

        // Fetch watched IDs for quick render checks
        $watchedIds = WatchlistItem::where('workspace_id', $workspaceId)
            ->pluck('person_id')
            ->toArray();

        $parties = PoliticalParty::all();
        $states = State::all();

        return view('livewire.person-list', [
            'people' => $people,
            'watchedIds' => $watchedIds,
            'parties' => $parties,
            'states' => $states
        ]);
    }
}
