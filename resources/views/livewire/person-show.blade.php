<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Breadcrumbs & Actions -->
  <div class="flex items-center justify-between">
    <a href="{{ route('people.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 flex items-center gap-1.5 transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
      Back to Politicians Directory
    </a>

    <div class="flex items-center gap-3">
      <a href="{{ route('portfolio.index', ['person_id' => $person->id]) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold shadow-sm transition-all flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
        View Investment Portfolio
      </a>
      
      <a href="{{ route('compare.index') }}?person1={{ $person->id }}" class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 rounded-xl text-xs font-bold transition-all flex items-center gap-2 shadow-sm">
        Compare Candidate
      </a>
    </div>
  </div>

  <!-- Person Header Card -->
  <div class="bg-white p-6 md:p-8 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
      
      <div class="flex items-center gap-5">
        <div class="w-20 h-20 rounded-2xl bg-indigo-600 text-white text-3xl font-extrabold flex items-center justify-center shadow-lg shadow-indigo-600/20">
          {{ substr($person->full_name, 0, 2) }}
        </div>
        
        <div>
          <div class="flex items-center gap-3">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $person->full_name }}</h1>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-indigo-50 border border-indigo-100 text-indigo-700">
              {{ $position?->party?->abbreviation ?? $position?->party?->name ?? 'Independent' }}
            </span>
          </div>

          <p class="text-sm text-gray-500 mt-1">
            {{ $position?->position ?? 'Public Figure' }} — {{ $position?->constituency?->name ?? 'Constituency' }} ({{ $position?->state?->name ?? 'State' }})
          </p>

          <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500">
            <span>Father: <strong class="text-gray-900">{{ $person->metadata['father_name'] ?? '—' }}</strong></span>
            <span>·</span>
            <span>Education: <strong class="text-gray-900">{{ $latestDeclaration?->education ?? $person->metadata['education'] ?? 'Self Declared' }}</strong></span>
            <span>·</span>
            <span>Criminal Cases: <strong class="{{ ($latestDeclaration?->criminal_cases_count ?? 0) > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $latestDeclaration?->criminal_cases_count ?? 0 }} cases</strong></span>
          </div>
        </div>
      </div>

      <!-- Financial Totals Summary -->
      @if ($latestDeclaration)
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 text-right min-w-[220px]">
          <div class="text-[10px] font-extrabold uppercase text-gray-400 tracking-wider">Total Declared Net Assets</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">₹ {{ number_format($latestDeclaration->total_assets, 2) }}</div>
          <div class="text-[10px] text-gray-500 mt-1">Filing Date: {{ $latestDeclaration->filing_date }}</div>
        </div>
      @endif

    </div>
  </div>

  <!-- Asset Disclosures & Holdings Breakdown Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Movable Assets Breakdown -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 pb-3">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
          Movable Assets
        </h3>
        <span class="text-sm font-extrabold text-indigo-600">₹ {{ number_format($latestDeclaration?->movable_assets ?? 0, 2) }}</span>
      </div>

      <div class="divide-y divide-gray-100">
        @forelse ($movableAssets as $asset)
          <div class="py-3 flex items-center justify-between text-xs">
            <div>
              <span class="font-bold text-gray-900 block">{{ $asset->description }}</span>
              <span class="text-[10px] text-gray-400 uppercase capitalize">{{ str_replace('_', ' ', $asset->asset_category) }} ({{ $asset->ownership_type }})</span>
            </div>
            <span class="font-bold text-indigo-600">₹ {{ number_format($asset->declared_value, 2) }}</span>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400">No movable asset records declared.</div>
        @endforelse
      </div>
    </div>

    <!-- Immovable Properties Breakdown -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 pb-3">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
          Immovable Properties
        </h3>
        <span class="text-sm font-extrabold text-amber-600">₹ {{ number_format($latestDeclaration?->immovable_assets ?? 0, 2) }}</span>
      </div>

      <div class="divide-y divide-gray-100">
        @forelse ($immovableProperties as $prop)
          <div class="py-3 flex items-center justify-between text-xs">
            <div>
              <span class="font-bold text-gray-900 block">{{ $prop->description }}</span>
              <span class="text-[10px] text-gray-400 uppercase capitalize">{{ str_replace('_', ' ', $prop->property_type) }} ({{ $prop->city ?? $prop->district }})</span>
            </div>
            <span class="font-bold text-amber-600">₹ {{ number_format($prop->declared_value, 2) }}</span>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400">No immovable property records declared.</div>
        @endforelse
      </div>
    </div>

    <!-- Liabilities & Debts -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between border-b border-gray-100 pb-3">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
          Liabilities & Dues
        </h3>
        <span class="text-sm font-extrabold text-rose-600">₹ {{ number_format($latestDeclaration?->total_liabilities ?? 0, 2) }}</span>
      </div>

      <div class="divide-y divide-gray-100">
        @forelse ($liabilities as $liab)
          <div class="py-3 flex items-center justify-between text-xs">
            <div>
              <span class="font-bold text-gray-900 block">{{ $liab->institution ?? 'Bank / Dues' }}</span>
              <span class="text-[10px] text-gray-400 uppercase capitalize">{{ str_replace('_', ' ', $liab->liability_type) }}</span>
            </div>
            <span class="font-bold text-rose-600">₹ {{ number_format($liab->outstanding_amount, 2) }}</span>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400">No liabilities declared.</div>
        @endforelse
      </div>
    </div>

  </div>

  <!-- Audit Change Log Trail -->
  <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
      <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
      Historical Audit Change Log
    </h3>

    <div class="space-y-3">
      @forelse ($changes as $c)
        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 flex items-center justify-between text-xs">
          <div>
            <span class="font-bold text-gray-900 capitalize block">{{ str_replace('_', ' ', $c->change_type) }}</span>
            <span class="text-[10px] text-gray-500">Entity: {{ $c->entity_type }} (ID #{{ $c->entity_id }})</span>
          </div>
          <div class="text-right">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $c->severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
              {{ $c->severity }}
            </span>
            <span class="text-[10px] text-gray-400 block mt-1">{{ $c->detected_at ? $c->detected_at->diffForHumans() : '' }}</span>
          </div>
        </div>
      @empty
        <div class="text-center py-6 text-xs text-gray-400">No audit log differences recorded across declarations.</div>
      @endforelse
    </div>
  </div>

</div>
