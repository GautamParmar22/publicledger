<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'PublicLedger Intelligence Platform')</title>
  
  <!-- Inter Font & Tailwind CSS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <style>
    body { font-family: 'Inter', sans-serif; }
    .glass-header {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid #E2E8F0;
    }
  </style>
  
  @livewireStyles
</head>
<body class="h-full bg-[#F8FAFC] text-gray-900 antialiased selection:bg-indigo-500 selection:text-white" x-data="{ sidebarOpen: false, notifMenuOpen: false }">

  <div class="min-h-screen flex flex-col md:flex-row bg-[#F8FAFC]">
    
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-white border-r border-gray-200 flex flex-col shrink-0">
      
      <!-- Logo Header -->
      <div class="h-16 px-6 flex items-center justify-between border-b border-gray-100">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-gray-900 font-extrabold text-xl tracking-tight">
          <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
          </div>
          <span class="font-extrabold tracking-tight">Public<span class="text-indigo-600">Ledger</span></span>
        </a>
      </div>

      <!-- Navigation Links -->
      <div class="flex-1 px-4 py-6 overflow-y-auto space-y-8">
        
        <div>
          <div class="px-3 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-3">Intelligence Hub</div>
          <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
              Executive Overview
            </a>
            
            <a href="{{ route('people.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('people.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
              Politicians & Figures
            </a>

            <a href="{{ route('portfolio.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('portfolio.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
              Portfolio & Investments
            </a>

            <a href="{{ route('compare.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('compare.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
              Side-by-Side Matrix
            </a>
          </nav>
        </div>

        <div>
          <div class="px-3 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-3">Data Ingestion</div>
          <nav class="space-y-1">
            <a href="{{ route('sources.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('sources.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
              Scraper & Queue Jobs
            </a>
            
            <a href="{{ route('alerts.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('alerts.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
              Alert Rules
            </a>
          </nav>
        </div>

        <div>
          <div class="px-3 text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-3">System & Account</div>
          <nav class="space-y-1">
            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('settings.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              Workspace Settings
            </a>
            
            <a href="{{ route('billing.index') }}" class="flex items-center gap-3 text-sm px-3.5 py-2.5 rounded-xl transition-all font-semibold {{ Request::routeIs('billing.*') ? 'bg-indigo-50 text-indigo-600 font-bold border border-indigo-100 shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
              Plans & Billing
            </a>
          </nav>
        </div>

      </div>

      <!-- Workspace Profile Bottom Card -->
      <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        <div class="flex items-center justify-between mb-3">
          <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
            <span class="text-xs font-semibold text-gray-700 truncate max-w-[130px]">{{ App\Support\TenantContext::getWorkspace()?->name ?? 'PublicLedger HQ' }}</span>
          </div>
          <span class="text-[10px] font-extrabold text-indigo-600 bg-indigo-50 border border-indigo-100 rounded px-1.5 py-0.5">ACTIVE</span>
        </div>
        <div class="flex items-center gap-3">
          <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-xs border border-indigo-200 shadow-sm">
            {{ substr(Auth::user()->name ?? 'GP', 0, 2) }}
          </span>
          <div class="flex-1 min-w-0">
            <div class="text-xs font-bold text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</div>
            <div class="text-[10px] text-gray-500 truncate">{{ Auth::user()->email ?? '' }}</div>
          </div>
          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-600 p-1 transition-colors" title="Sign Out">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </button>
          </form>
        </div>
      </div>

    </aside>

    <!-- Main Content Container -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
      
      <!-- Top Glass Header -->
      <header class="glass-header h-16 flex items-center justify-between px-6 sticky top-0 z-30 shrink-0">
        <!-- Search bar -->
        <div class="w-full max-w-md hidden sm:block relative">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
          </span>
          <input type="text" placeholder="Search politicians, affidavits, stocks or investments..." class="w-full pl-10 pr-4 py-2 bg-gray-50/80 border border-gray-200 rounded-xl text-xs text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
        </div>

        <div class="flex items-center gap-4 ml-auto">
          <!-- Notification Bell -->
          <div class="relative">
            <button @click="notifMenuOpen = !notifMenuOpen" class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-colors relative">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
              @php
                $unreviewedCount = \App\Models\DataChange::count();
              @endphp
              @if ($unreviewedCount > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-indigo-500 rounded-full"></span>
              @endif
            </button>
            
            <!-- Dropdown notifications -->
            <div x-show="notifMenuOpen" @click.away="notifMenuOpen = false" class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 p-4 space-y-3 z-50 text-gray-900" style="display: none;">
              <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                <span class="text-xs font-bold text-gray-900">Recent Data Audit Logs</span>
                <span class="text-[10px] text-indigo-600 font-semibold bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded-full">{{ $unreviewedCount }} total</span>
              </div>
              <div class="space-y-2 text-xs max-h-60 overflow-y-auto">
                @php
                  $latestChanges = \App\Models\DataChange::with('person')->latest('detected_at')->take(5)->get();
                @endphp
                @forelse ($latestChanges as $lc)
                  <a href="{{ route('people.show', $lc->person_id) }}" class="block p-2.5 hover:bg-gray-50 rounded-xl transition-colors">
                    <span class="font-bold text-gray-900 block">{{ $lc->person ? $lc->person->full_name : 'Candidate Profile' }}</span>
                    <span class="text-gray-500 capitalize font-medium text-[11px]">{{ str_replace('_', ' ', $lc->change_type) }}</span>
                    <span class="text-[10px] text-indigo-600 block mt-1">{{ $lc->detected_at ? $lc->detected_at->diffForHumans() : '' }}</span>
                  </a>
                @empty
                  <div class="text-center py-4 text-gray-400">No data changes logged yet.</div>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Main Content Area -->
      <main class="flex-1">
        {{ $slot ?? '' }}
        @yield('content')
      </main>

    </div>

  </div>

  @livewireScripts
</body>
</html>
