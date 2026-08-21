<?php

namespace App\Livewire;

use App\Models\Asset;
use App\Models\DataChange;
use App\Models\Declaration;
use App\Models\Person;
use App\Models\Property;
use App\Models\Liability;
use App\Support\TenantContext;
use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Render the dashboard view.
     */
    public function render()
    {
        // GP - 21-08-2026 code comment - Render dashboard stats and recent change feeds
        
        $workspaceId = TenantContext::getWorkspaceId();

        // Database stats
        $stats = [
            'people_count' => Person::count(),
            'declarations_count' => Declaration::count(),
            'total_assets' => Asset::sum('declared_value') + Property::sum('declared_value'),
            'total_liabilities' => Liability::sum('outstanding_amount')
        ];

        // Recent change detection history feed
        $recentChanges = DataChange::with(['person', 'document'])
            ->latest('detected_at')
            ->take(5)
            ->get();

        // Get monitored people for this workspace
        $watchlist = Person::whereHas('watchlists', function ($q) use ($workspaceId) {
            $q->where('workspace_id', $workspaceId);
        })->with(['declarations'])->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'recentChanges' => $recentChanges,
            'watchlist' => $watchlist
        ])->extends('layouts.app')->section('content');
    }
}
