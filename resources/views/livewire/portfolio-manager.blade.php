<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-200 pb-6">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-2">
        <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span> Multi-Person Wealth & Investment Audit Desk
      </div>
      <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Portfolio, Investments & Insurance Analytics</h1>
      <p class="text-sm text-gray-500 mt-1">Audit stock market equities, bank deposits, insurance policies, and real estate holdings across candidates.</p>
    </div>
    
    <div class="flex items-center gap-3">
      @if ($securityId || $personId || $categoryFilter !== 'all')
        <button wire:click="resetFilters" class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
          <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
          Reset Filters
        </button>
      @endif

      <a href="{{ route('compare.index') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        Compare Matrix
      </a>
    </div>
  </div>

  <!-- Portfolio Summary KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <!-- Securities & Stock Holdings -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Equities & Stocks</div>
          <div class="text-2xl font-extrabold text-indigo-600 mt-1">₹ {{ number_format($totalSecuritiesValue, 2) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Shares, Mutual Funds & Bonds</div>
    </div>

    <!-- Bank & Fixed Deposits -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Bank & Fixed Deposits</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">₹ {{ number_format($totalBankDepositValue, 2) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Savings & Term Deposits</div>
    </div>

    <!-- Insurance Policies & Pension -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Insurance & Pensions</div>
          <div class="text-2xl font-extrabold text-teal-600 mt-1">₹ {{ number_format($totalInsuranceValue, 2) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-teal-50 border border-teal-100 text-teal-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">LIC Policies & Pension Funds</div>
    </div>

    <!-- Real Estate & Immovable Property -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Real Estate & Properties</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">₹ {{ number_format($totalPropertyValue, 2) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Land & Residential Buildings</div>
    </div>

  </div>

  <!-- Selected Security Multi-Candidate Breakdown Panel -->
  @if ($selectedSecurityObj)
    <div class="bg-indigo-900 text-white p-6 rounded-2xl border border-indigo-800 shadow-xl space-y-6">
      <div class="flex items-center justify-between border-b border-indigo-800 pb-4">
        <div>
          <div class="text-xs font-bold uppercase text-indigo-300 tracking-wider">Multi-Candidate Shareholding Inspection</div>
          <h2 class="text-2xl font-extrabold text-white mt-1">{{ $selectedSecurityObj->name }}</h2>
        </div>
        <button wire:click="selectSecurity(null)" class="text-xs font-bold bg-indigo-800 hover:bg-indigo-700 text-indigo-200 px-3 py-1.5 rounded-lg transition-all">
          Clear Security Filter ✕
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($selectedSecurityObj->holdings as $holding)
          <div class="p-4 bg-indigo-950/80 rounded-xl border border-indigo-800/80 space-y-2">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-md shrink-0">
                {{ substr($holding->person?->full_name ?? 'C', 0, 2) }}
              </span>
              <div>
                <a href="{{ route('people.show', $holding->person_id) }}" class="font-bold text-white text-sm hover:text-indigo-300 transition-colors block">
                  {{ $holding->person?->full_name }}
                </a>
                <span class="text-[11px] text-indigo-300 capitalize">{{ $holding->holder_name }} ({{ $holding->ownership_type }})</span>
              </div>
            </div>

            <div class="pt-2 border-t border-indigo-800/60 flex items-center justify-between text-xs">
              <span class="text-indigo-300">Declared Value:</span>
              <span class="font-bold text-emerald-400">₹ {{ number_format($holding->declared_value, 2) }}</span>
            </div>

            @if (!empty($holding->metadata['raw']))
              <div class="text-[10px] text-indigo-300 bg-indigo-900/60 p-2 rounded border border-indigo-800">
                {{ $holding->metadata['raw'] }}
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <!-- Multi-Person Stock & Property Similarity Overlap Matrix -->
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-100 pb-4">
      <div>
        <h2 class="text-lg font-extrabold text-gray-900 flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
          Multi-Person Stock & Property Similarity Matrix
        </h2>
        <p class="text-xs text-gray-500 mt-0.5">Identifies shared stock holdings, common company equities, and identical property locations across multiple public figures.</p>
      </div>

      <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100">
        Cross-Candidate Similarity Engine
      </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      
      <!-- Shared Stock Holdings -->
      <div class="space-y-3">
        <h3 class="text-xs font-extrabold text-gray-700 uppercase tracking-wider flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-indigo-600"></span> Shared Stock Holdings & Equities
        </h3>

        @forelse ($overlapAnalysis['shared_securities'] as $secId => $holdings)
          @php $firstHolding = $holdings->first(); @endphp
          <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-2 hover:border-indigo-300 transition-all">
            <div class="flex items-center justify-between">
              <button wire:click="selectSecurity({{ $secId }})" class="font-bold text-gray-900 text-xs hover:text-indigo-600 transition-colors text-left flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                {{ $firstHolding->security?->name ?? 'Security' }}
              </button>
              <button wire:click="selectSecurity({{ $secId }})" class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-700 border border-indigo-200 hover:bg-indigo-600 hover:text-white transition-all uppercase">
                Filter Owners ({{ count($holdings) }})
              </button>
            </div>
            
            <div class="text-xs text-gray-600 pt-1 border-t border-gray-200">
              <span class="font-semibold text-gray-500 text-[11px]">Shareholder Candidates:</span>
              <div class="flex flex-wrap gap-2 mt-1.5">
                @foreach ($holdings as $h)
                  <a href="{{ route('people.show', $h->person_id) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-gray-200 text-xs font-bold text-gray-800 hover:text-indigo-600 hover:border-indigo-300 transition-all shadow-sm">
                    <span class="w-5 h-5 rounded bg-indigo-100 text-indigo-700 text-[10px] flex items-center justify-center font-extrabold">
                      {{ substr($h->person?->full_name ?? 'C', 0, 2) }}
                    </span>
                    {{ $h->person?->full_name }}
                    <span class="text-indigo-600 font-bold ml-1">₹ {{ number_format($h->declared_value, 0) }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
            No duplicate stock holdings detected between candidates.
          </div>
        @endforelse
      </div>

      <!-- Shared Property Locations -->
      <div class="space-y-3">
        <h3 class="text-xs font-extrabold text-gray-700 uppercase tracking-wider flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-amber-600"></span> Shared Property Cities & Districts
        </h3>

        @forelse ($overlapAnalysis['shared_properties'] as $city => $props)
          <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-2">
            <div class="flex items-center justify-between">
              <span class="font-bold text-gray-900 text-xs">Real Estate in {{ $city }}</span>
              <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 uppercase">
                {{ count($props) }} Properties
              </span>
            </div>
            
            <div class="text-xs text-gray-600 pt-1 border-t border-gray-200">
              <span class="font-semibold text-gray-500 text-[11px]">Property Owners:</span>
              <div class="flex flex-wrap gap-2 mt-1.5">
                @foreach ($props as $pr)
                  <a href="{{ route('people.show', $pr->person_id) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-gray-200 text-xs font-bold text-gray-800 hover:text-amber-600 hover:border-amber-300 transition-all shadow-sm">
                    <span class="w-5 h-5 rounded bg-amber-100 text-amber-800 text-[10px] flex items-center justify-center font-extrabold">
                      {{ substr($pr->person?->full_name ?? 'C', 0, 2) }}
                    </span>
                    {{ $pr->person?->full_name }}
                    <span class="text-amber-600 font-bold ml-1">₹ {{ number_format($pr->declared_value, 0) }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400 bg-gray-50 rounded-xl border border-dashed border-gray-200">
            No overlapping property locations detected between candidates.
          </div>
        @endforelse
      </div>

    </div>
  </div>

  <!-- Filter Controls Bar -->
  <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex flex-col md:flex-row items-center gap-4">
    <div class="w-full md:w-64">
      <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Filter by Candidate</label>
      <select wire:model.live="personId" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">All Candidates & Figures</option>
        @foreach ($people as $p)
          <option value="{{ $p->id }}">{{ $p->full_name }}</option>
        @endforeach
      </select>
    </div>

    <div class="w-full md:w-72">
      <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Filter by Stock / Security Name</label>
      <select wire:model.live="securityId" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">All Securities & Stocks</option>
        @foreach ($allSecurities as $s)
          <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->holdings_count }} holders)</option>
        @endforeach
      </select>
    </div>

    <div class="w-full md:w-64">
      <label class="block text-[10px] font-extrabold text-gray-400 uppercase tracking-wider mb-1">Filter by Asset Category</label>
      <select wire:model.live="categoryFilter" class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="all">All Asset Categories</option>
        <option value="cash">Cash & Currency</option>
        <option value="bank_deposit">Bank Deposits & Term Deposits</option>
        <option value="vehicle">Motor Vehicles & Ships</option>
        <option value="insurance">Insurance Policies & Pensions</option>
      </select>
    </div>
  </div>

  <!-- Stock Securities & Investment Holdings Table -->
  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden space-y-4 p-6">
    <div class="flex items-center justify-between">
      <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
        Stock Market Holdings & Listed Securities
      </h3>
      <span class="text-xs text-gray-500 font-medium">Showing {{ count($securitiesList) }} holdings</span>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead>
          <tr class="border-b border-gray-200 text-gray-400 font-semibold uppercase tracking-wider text-[10px] bg-gray-50/50">
            <th class="py-3.5 px-4">Candidate / Owner</th>
            <th class="py-3.5 px-4">Security / Company Name & Raw Notes</th>
            <th class="py-3.5 px-4">Security Type</th>
            <th class="py-3.5 px-4">Quantity / Share %</th>
            <th class="py-3.5 px-4 text-right">Declared Value</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($securitiesList as $sec)
            <tr class="hover:bg-gray-50/60 transition-colors">
              <td class="py-3.5 px-4 font-bold text-gray-900">
                <a href="{{ route('people.show', $sec->person_id) }}" class="hover:text-indigo-600 transition-colors flex items-center gap-2">
                  <span class="w-7 h-7 rounded bg-indigo-100 text-indigo-700 text-[10px] flex items-center justify-center font-extrabold">
                    {{ substr($sec->person?->full_name ?? 'C', 0, 2) }}
                  </span>
                  {{ $sec->person?->full_name }}
                </a>
              </td>
              <td class="py-3.5 px-4">
                <button wire:click="selectSecurity({{ $sec->security_id }})" class="font-bold text-gray-900 hover:text-indigo-600 transition-colors text-left block text-xs">
                  {{ $sec->security?->name ?? 'Securities / Shares' }}
                </button>
                @if (!empty($sec->metadata['raw']))
                  <span class="text-[11px] text-gray-500 font-medium block mt-0.5 max-w-md bg-gray-50 p-1.5 rounded border border-gray-100">{{ $sec->metadata['raw'] }}</span>
                @endif
              </td>
              <td class="py-3.5 px-4">
                <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase">
                  {{ $sec->security?->security_type ?? 'equity' }}
                </span>
              </td>
              <td class="py-3.5 px-4 font-mono text-gray-700">
                @if ($sec->quantity > 0)
                  <span class="font-bold text-gray-900">{{ number_format($sec->quantity) }}</span>
                @else
                  <span class="text-gray-400 text-[11px]">As declared in affidavit</span>
                @endif
              </td>
              <td class="py-3.5 px-4 text-right font-bold text-indigo-600">₹ {{ number_format($sec->declared_value, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-gray-400">No stock security holdings match the selected filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Immovable Real Estate Properties Table -->
  <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden space-y-4 p-6">
    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
      <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
      Immovable Property & Real Estate Portfolio
    </h3>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead>
          <tr class="border-b border-gray-200 text-gray-400 font-semibold uppercase tracking-wider text-[10px] bg-gray-50/50">
            <th class="py-3.5 px-4">Candidate</th>
            <th class="py-3.5 px-4">Property Description</th>
            <th class="py-3.5 px-4">Type</th>
            <th class="py-3.5 px-4">Location</th>
            <th class="py-3.5 px-4 text-right">Declared Valuation</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($propertiesList as $prop)
            <tr class="hover:bg-gray-50/60 transition-colors">
              <td class="py-3.5 px-4 font-bold text-gray-900">
                <a href="{{ route('people.show', $prop->person_id) }}" class="hover:text-indigo-600 transition-colors">
                  {{ $prop->person?->full_name }}
                </a>
              </td>
              <td class="py-3.5 px-4 font-semibold text-gray-800">{{ $prop->description }}</td>
              <td class="py-3.5 px-4">
                <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-100 uppercase">
                  {{ str_replace('_', ' ', $prop->property_type) }}
                </span>
              </td>
              <td class="py-3.5 px-4 text-gray-600">{{ $prop->city ?? $prop->district }}</td>
              <td class="py-3.5 px-4 text-right font-bold text-amber-600">₹ {{ number_format($prop->declared_value, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-gray-400">No real estate property records match the selected filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
