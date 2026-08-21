<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Header Area -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-200 pb-6">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-2">
        <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span> Live Intelligence Feed
      </div>
      <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Public Data Intelligence Overview</h1>
      <p class="text-sm text-gray-500 mt-1">Workspace overview of monitored candidates, declarations, and data auditing logs.</p>
    </div>
    
    <div class="flex items-center gap-3">
      <a href="{{ route('portfolio.index') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
        Portfolio & Investments Analytics
      </a>
    </div>
  </div>

  <!-- Stats KPI Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <!-- Stat 1: Politicians -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Politicians Monitored</div>
          <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ number_format($stats['people_count']) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Indexed public profile records</div>
    </div>

    <!-- Stat 2: Declarations -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Affidavits Parsed</div>
          <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ number_format($stats['declarations_count']) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Election Commission filings</div>
    </div>

    <!-- Stat 3: Declared Assets -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Declared Assets</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1 truncate">₹ {{ number_format($stats['total_assets'], 0) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Total movable & immovable disclosures</div>
    </div>

    <!-- Stat 4: Total Liabilities -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Liabilities</div>
          <div class="text-2xl font-extrabold text-rose-600 mt-1 truncate">₹ {{ number_format($stats['total_liabilities'], 0) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Declared debts & bank loans</div>
    </div>

  </div>

  <!-- Workspace Main Panels -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left Column: Watchlist -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm lg:col-span-2 space-y-5">
      <div class="flex items-center justify-between border-b border-gray-100 pb-4">
        <h2 class="text-base font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
          Monitored Candidates & Figures
        </h2>
        <a href="{{ route('people.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 transition-colors">View All Directory →</a>
      </div>

      <div class="divide-y divide-gray-100">
        @forelse ($watchlist as $person)
          @php
            $pos = $person->positions()->latest('id')->first();
            $dec = $person->declarations()->latest('id')->first();
          @endphp
          <div class="py-3.5 flex items-center justify-between hover:bg-gray-50 px-3 rounded-xl transition-colors">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center border border-indigo-200 shadow-sm">
                {{ substr($person->full_name, 0, 2) }}
              </span>
              <div>
                <a href="{{ route('people.show', $person->id) }}" class="text-sm font-bold text-gray-900 hover:text-indigo-600 transition-colors block">{{ $person->full_name }}</a>
                <span class="text-xs text-gray-500 font-medium">{{ $pos ? ($pos->party?->abbreviation ?? $pos->party?->name) : 'Independent' }} | {{ $pos ? $pos->constituency?->name : 'N/A' }}</span>
              </div>
            </div>
            <div class="text-right">
              @if ($dec)
                <span class="text-sm font-bold text-indigo-600 block">₹ {{ number_format($dec->total_assets, 0) }}</span>
                <span class="text-[10px] text-gray-400 uppercase block font-semibold">{{ $dec->election ? $dec->election->name : 'Affidavit' }}</span>
              @else
                <span class="text-xs font-semibold text-gray-400 block">No data</span>
              @endif
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-gray-400 text-xs">
            No candidates added to watchlist yet. Browse the politicians directory to add figures.
          </div>
        @endforelse
      </div>
    </div>

    <!-- Right Column: Recent Data Change Audits -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-5">
      <div class="flex items-center justify-between border-b border-gray-100 pb-4">
        <h2 class="text-base font-bold text-gray-900 uppercase tracking-wider">Recent Audit Changes</h2>
        <span class="text-[10px] font-extrabold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-full">REALTIME</span>
      </div>

      <div class="space-y-3">
        @forelse ($recentChanges as $change)
          <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 space-y-1">
            <div class="flex items-center justify-between">
              <a href="{{ route('people.show', $change->person_id) }}" class="text-xs font-bold text-gray-900 hover:text-indigo-600 transition-colors">
                {{ $change->person ? $change->person->full_name : 'Candidate Profile' }}
              </a>
              <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $change->severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                {{ $change->severity }}
              </span>
            </div>
            <div class="text-[11px] text-gray-500 capitalize">{{ str_replace('_', ' ', $change->change_type) }}</div>
            <div class="text-[10px] text-gray-400 pt-1 flex items-center justify-between border-t border-gray-200 mt-2">
              <span>Detected {{ $change->detected_at ? $change->detected_at->diffForHumans() : '' }}</span>
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-gray-400 text-xs">
            No change audits detected across sequential declarations.
          </div>
        @endforelse
      </div>
    </div>

  </div>

</div>
