<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-200 pb-6">
    <div>
      <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Politicians & Public Figures Directory</h1>
      <p class="text-sm text-gray-500 mt-1">Browse, filter, and audit election candidates, ministers, and public disclosures.</p>
    </div>
    
    <div class="flex items-center gap-3">
      <a href="{{ route('portfolio.index') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
        Portfolio Analysis
      </a>
    </div>
  </div>

  <!-- Search & Filter Controls -->
  <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row items-center gap-4">
    <div class="flex-1 w-full relative">
      <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
      </span>
      <input type="text" wire:model.live="search" placeholder="Search by candidate name or father's name..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
    </div>

    <div class="w-full md:w-56">
      <select wire:model.live="partyFilter" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">All Political Parties</option>
        @foreach ($parties as $party)
          <option value="{{ $party->id }}">{{ $party->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="w-full md:w-56">
      <select wire:model.live="stateFilter" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">All States / Regions</option>
        @foreach ($states as $state)
          <option value="{{ $state->id }}">{{ $state->name }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <!-- Candidate Directory Table -->
  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead>
          <tr class="border-b border-gray-200 text-gray-400 font-semibold uppercase tracking-wider text-[10px] bg-gray-50/50">
            <th class="py-4 px-6">Candidate / Figure</th>
            <th class="py-4 px-4">Party</th>
            <th class="py-4 px-4">Constituency</th>
            <th class="py-4 px-4">Declarations</th>
            <th class="py-4 px-4 text-right">Movable Assets</th>
            <th class="py-4 px-4 text-right">Immovable Assets</th>
            <th class="py-4 px-6 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($people as $person)
            @php
              $pos = $person->positions->first();
              $dec = $person->declarations->first();
            @endphp
            <tr class="hover:bg-gray-50/60 transition-colors">
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs border border-indigo-200 shadow-sm shrink-0">
                    {{ substr($person->full_name, 0, 2) }}
                  </span>
                  <div>
                    <a href="{{ route('people.show', $person->id) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition-colors block">
                      {{ $person->full_name }}
                    </a>
                    <span class="text-[11px] text-gray-500 font-medium">Age: {{ $person->metadata['age'] ?? '—' }} | {{ $person->metadata['education'] ?? 'Self declared' }}</span>
                  </div>
                </div>
              </td>
              <td class="py-4 px-4">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-50 border border-indigo-100 text-indigo-700 uppercase">
                  {{ $pos?->party?->abbreviation ?? $pos?->party?->name ?? 'Independent' }}
                </span>
              </td>
              <td class="py-4 px-4 text-gray-700 font-medium">
                {{ $pos?->constituency?->name ?? '—' }}
                <span class="block text-[10px] text-gray-400">{{ $pos?->state?->name ?? '' }}</span>
              </td>
              <td class="py-4 px-4">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                  {{ $person->declarations_count }} Filed
                </span>
              </td>
              <td class="py-4 px-4 text-right font-bold text-indigo-600">
                ₹ {{ number_format($dec?->movable_assets ?? 0, 2) }}
              </td>
              <td class="py-4 px-4 text-right font-bold text-amber-600">
                ₹ {{ number_format($dec?->immovable_assets ?? 0, 2) }}
              </td>
              <td class="py-4 px-6 text-right">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('portfolio.index', ['person_id' => $person->id]) }}" class="px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold border border-indigo-100 transition-colors" title="View Portfolio & Investments">
                    Portfolio
                  </a>
                  <a href="{{ route('people.show', $person->id) }}" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-xs font-bold transition-all">
                    Audit Profile
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-12 text-center text-gray-400">
                No politician profiles match your search filters.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="p-4 border-t border-gray-100">
      {{ $people->links() }}
    </div>
  </div>

</div>
