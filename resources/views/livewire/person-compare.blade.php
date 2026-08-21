<div class="p-6 md:p-8 max-w-7xl mx-auto space-y-8 text-gray-900">
  
  <!-- Header -->
  <div class="border-b border-gray-200 pb-6">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-2">
      <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span> Side-by-Side Audit Matrix
    </div>
    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Candidate Comparison Matrix</h1>
    <p class="text-sm text-gray-500 mt-1">Select two public figures to compare financial disclosures, asset growth, and liabilities side-by-side.</p>
  </div>

  <!-- Candidate Selectors -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
    <div>
      <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Select First Candidate</label>
      <select wire:model.live="person1Id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">Choose Candidate 1...</option>
        @foreach ($allPeople as $p)
          <option value="{{ $p->id }}">{{ $p->full_name }}</option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Select Second Candidate</label>
      <select wire:model.live="person2Id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
        <option value="">Choose Candidate 2...</option>
        @foreach ($allPeople as $p)
          <option value="{{ $p->id }}">{{ $p->full_name }}</option>
        @endforeach
      </select>
    </div>
  </div>

  @if (!empty($comparison))
    <!-- Side by Side Matrix -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      @foreach ($comparison as $cData)
        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm space-y-6">
          <div class="flex items-center gap-4 border-b border-gray-100 pb-4">
            <div class="w-14 h-14 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xl shadow-sm border border-indigo-200">
              {{ substr($cData['name'], 0, 2) }}
            </div>
            <div>
              <h2 class="text-xl font-extrabold text-gray-900">{{ $cData['name'] }}</h2>
              <span class="text-xs text-indigo-600 font-bold">{{ $cData['party'] }} | {{ $cData['constituency'] }} ({{ $cData['state'] }})</span>
            </div>
          </div>

          <div class="space-y-3">
            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex justify-between items-center text-xs">
              <span class="text-gray-500 font-medium">Total Movable Assets:</span>
              <span class="font-bold text-indigo-600 text-sm">₹ {{ number_format($cData['movable_assets'], 2) }}</span>
            </div>
            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex justify-between items-center text-xs">
              <span class="text-gray-500 font-medium">Total Immovable Assets:</span>
              <span class="font-bold text-amber-600 text-sm">₹ {{ number_format($cData['immovable_assets'], 2) }}</span>
            </div>
            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex justify-between items-center text-xs">
              <span class="text-gray-500 font-medium">Total Liabilities:</span>
              <span class="font-bold text-rose-600 text-sm">₹ {{ number_format($cData['total_liabilities'], 2) }}</span>
            </div>
            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex justify-between items-center text-xs">
              <span class="text-gray-500 font-medium">Criminal Cases Count:</span>
              <span class="font-bold {{ $cData['criminal_cases'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                {{ $cData['criminal_cases'] }} cases
              </span>
            </div>
            <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-200 flex justify-between items-center text-xs">
              <span class="text-gray-500 font-medium">Education Qualification:</span>
              <span class="font-semibold text-gray-900">{{ $cData['education'] }}</span>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <div class="bg-white p-12 rounded-2xl border border-gray-200 text-center text-gray-400 text-sm shadow-sm">
      Select candidate 1 and candidate 2 above to render the side-by-side audit comparison matrix.
    </div>
  @endif

</div>
