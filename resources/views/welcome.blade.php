<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PublicLedger — Political & Public Figure Data Intelligence Platform</title>
  <meta name="description" content="PublicLedger monitors election affidavits, tracks minister wealth shifts, indexes property disclosures, and alerts analysts on change events.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#0F172A] text-slate-100 selection:bg-emerald-500 selection:text-white">

  <!-- Header / Navigation -->
  <header class="sticky top-0 z-50 bg-slate-900/80 backdrop-blur-xl border-b border-slate-800/80">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
      <a href="/" class="flex items-center gap-3 text-white font-extrabold text-2xl tracking-tight">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
        </div>
        <span class="font-extrabold tracking-tight">Public<span class="text-emerald-400">Ledger</span></span>
      </a>

      <div class="flex items-center gap-4">
        @auth
          <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl text-sm shadow-md transition-all">Go to Workspace</a>
        @else
          <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-300 hover:text-white transition-colors">Sign In</a>
          <a href="{{ route('register') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl text-sm shadow-md transition-all">Get Started</a>
        @endauth
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative pt-20 pb-24 overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-gradient-to-b from-emerald-500/10 via-teal-500/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
      <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/80 border border-slate-700/80 text-emerald-400 text-xs font-semibold mb-8 shadow-sm">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Public Data & Election Affidavit Intelligence Platform
      </div>

      <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-white leading-tight">
        Monitor Public Figures, <br/>
        <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-cyan-400 bg-clip-text text-transparent">Audit Wealth & Affidavits</span>
      </h1>

      <p class="mt-6 text-lg md:text-xl text-slate-400 max-w-3xl mx-auto leading-relaxed">
        Automated ingestion, normalization, and audit trails for Election Commission affidavits, MyNeta records, IAS/IPS property disclosures, and asset shifts across elections.
      </p>

      <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold rounded-2xl text-base shadow-xl shadow-emerald-600/25 transition-all transform active:scale-95">
          Launch Intelligence Dashboard
        </a>
        <a href="{{ route('people.index') }}" class="w-full sm:w-auto px-8 py-4 bg-slate-800/90 hover:bg-slate-800 text-slate-200 font-bold rounded-2xl text-base border border-slate-700 transition-all">
          Explore Politicians Directory
        </a>
      </div>
    </div>
  </section>

  <!-- Feature Grid -->
  <section class="py-20 bg-slate-900/60 border-t border-slate-800/80">
    <div class="max-w-7xl mx-auto px-6">
      <div class="text-center max-w-2xl mx-auto mb-16">
        <h2 class="text-3xl font-extrabold text-white tracking-tight">Enterprise Infrastructure for Public Transparency</h2>
        <p class="mt-3 text-slate-400 text-sm">Designed for investigative journalists, policy research institutes, and data analysts.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-emerald-500/40 transition-all">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xl mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Asset Revaluation Audit</h3>
          <p class="text-slate-400 text-sm leading-relaxed">
            Automatically calculates net worth growth between sequential election affidavits, flagging unexpected asset surges or undisclosed liabilities.
          </p>
        </div>

        <!-- Feature 2 -->
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-emerald-500/40 transition-all">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xl mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">SSRF-Safe Crawler Queue</h3>
          <p class="text-slate-400 text-sm leading-relaxed">
            Multi-stage background worker pipeline with rate limiting, DNS loop prevention, and raw HTML snapshotting for historical audit safety.
          </p>
        </div>

        <!-- Feature 3 -->
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-emerald-500/40 transition-all">
          <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xl mb-6">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
          </div>
          <h3 class="text-xl font-bold text-white mb-3">Side-by-Side Matrix</h3>
          <p class="text-slate-400 text-sm leading-relaxed">
            Compare public figures side-by-side across movable assets, agricultural land, corporate equities, criminal disclosures, and liabilities.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-10 bg-slate-950 border-t border-slate-800/80 text-center text-xs text-slate-500">
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-2 font-bold text-slate-300">
        <span>Public<span class="text-emerald-400">Ledger</span></span>
      </div>
      <div>
        © 2026 PublicLedger Data Intelligence Platform. All rights reserved.
      </div>
    </div>
  </footer>

</body>
</html>
