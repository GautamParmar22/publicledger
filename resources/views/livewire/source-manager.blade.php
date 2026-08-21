<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Header -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-200 pb-6">
    <div>
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-2">
        <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span> SSRF-Safe Ingestion Infrastructure
      </div>
      <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Scraper & Queue Worker Manager</h1>
      <p class="text-sm text-gray-500 mt-1">Monitor background queue jobs, discover election collections, and trigger candidate affidavit crawlers.</p>
    </div>
    
    <div class="flex items-center gap-3">
      <button wire:click="$refresh" class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 rounded-xl text-xs font-bold border border-gray-200 transition-all flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
        Refresh Queue Metrics
      </button>
    </div>
  </div>

  @if (session()->has('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-sm flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span class="font-semibold">{{ session('success') }}</span>
      </div>
    </div>
  @endif

  @if (session()->has('error'))
    <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-xl text-sm flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        <span class="font-semibold">{{ session('error') }}</span>
      </div>
    </div>
  @endif

  <!-- Queue Status KPI Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    
    <!-- Pending Worker Queue Jobs -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Queue Worker Jobs</div>
          <div class="text-3xl font-extrabold text-gray-900 mt-1">{{ number_format($pendingQueueJobs) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500 flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full {{ $pendingQueueJobs > 0 ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' }}"></span>
        {{ $pendingQueueJobs > 0 ? 'Queue workers actively processing jobs' : 'Queue idle — ready for new jobs' }}
      </div>
    </div>

    <!-- Completed Documents -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Parsed Affidavits</div>
          <div class="text-3xl font-extrabold text-emerald-600 mt-1">{{ number_format($completedDocsCount) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Successfully normalized into DB</div>
    </div>

    <!-- Queued Documents -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Queued Documents</div>
          <div class="text-3xl font-extrabold text-indigo-600 mt-1">{{ number_format($pendingDocsCount) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Awaiting background worker execution</div>
    </div>

    <!-- Failed Jobs -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm relative overflow-hidden">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Failed Queue Jobs</div>
          <div class="text-3xl font-extrabold {{ $failedQueueJobs > 0 ? 'text-rose-600' : 'text-gray-400' }} mt-1">{{ number_format($failedQueueJobs) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center font-bold">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
      </div>
      <div class="mt-4 text-[11px] text-gray-500">Exceptions or timeout events</div>
    </div>

  </div>

  <!-- Manual Scraper Panel -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- URL Scraper Launcher -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-6">
      <div>
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
          <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
          Direct Candidate Affidavit Scraper
        </h3>
        <p class="text-xs text-gray-500 mt-1">Enter any MyNeta candidate profile URL to parse financial disclosures and map to the database schema.</p>
      </div>

      <form wire:submit.prevent="runManualImport" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Candidate Profile URL</label>
          <input type="url" wire:model="manualUrl" placeholder="https://myneta.info/LokSabha2024/candidate.php?candidate_id=14187" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
          @error('manualUrl') <span class="text-xs text-rose-600 mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-6 pt-1">
          <label class="text-xs font-semibold text-gray-700 uppercase tracking-wider">Execution Strategy:</label>
          <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
            <input type="radio" wire:model="importMode" value="sync" class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
            <span>Synchronous Ingestion (Immediate)</span>
          </label>
          <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer">
            <input type="radio" wire:model="importMode" value="async" class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
            <span>Async Queue Job (`FetchSourceDocument`)</span>
          </label>
        </div>

        <div class="pt-2 flex items-center justify-between">
          <div class="text-[11px] text-gray-400 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            SSRF Protection Enabled: Restricts private RFC1918 IPs
          </div>

          <button type="submit" wire:loading.attr="disabled" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2">
            <span wire:loading.remove>Run Scraper Pipeline</span>
            <span wire:loading class="flex items-center gap-2">
              <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
              Processing...
            </span>
          </button>
        </div>
      </form>
    </div>

    <!-- Data Sources Status List -->
    <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-4">
      <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path></svg>
        Registered Data Sources
      </h3>

      <div class="space-y-3">
        @forelse ($sources as $s)
          <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex items-center justify-between">
            <div>
              <div class="text-xs font-bold text-gray-900 flex items-center gap-2">
                {{ $s->name }}
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
              </div>
              <div class="text-[10px] text-gray-500 mt-0.5">{{ $s->base_url }}</div>
            </div>
            <div class="text-right">
              <span class="text-xs font-bold text-indigo-600 block">{{ $s->documents_count }} docs</span>
              <span class="text-[10px] text-gray-400">{{ $s->collections_count }} collections</span>
            </div>
          </div>
        @empty
          <div class="text-center py-6 text-xs text-gray-400">No sources registered.</div>
        @endforelse
      </div>
    </div>

  </div>

</div>
