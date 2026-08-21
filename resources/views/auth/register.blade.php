<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up — PublicLedger</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#0F172A] text-slate-100 min-h-screen flex">
  
  <div class="w-full flex flex-col lg:flex-row min-h-screen">
    <!-- Left Column -->
    <div class="hidden lg:flex lg:w-1/2 bg-slate-900 text-slate-100 p-12 flex-col justify-between relative overflow-hidden border-r border-slate-800">
      <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 opacity-95 z-0"></div>
      
      <div class="relative z-10">
        <a href="/" class="flex items-center gap-3 text-white font-extrabold text-2xl tracking-tight">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
          </div>
          <span class="font-extrabold tracking-tight text-white">Public<span class="text-emerald-400">Ledger</span></span>
        </a>
      </div>

      <div class="relative z-10 my-auto max-w-md">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold mb-6">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Political & Public Figure Data Intelligence
        </div>
        <blockquote class="text-2xl font-semibold leading-relaxed text-white">
          "Track wealth accumulation, affidavit changes, and institutional holdings across ministers and election candidates."
        </blockquote>
      </div>

      <div class="relative z-10 text-xs text-slate-400 flex items-center gap-6">
        <span>© 2026 PublicLedger Platform</span>
        <span>·</span>
        <span>Public Data Intelligence Desk</span>
      </div>
    </div>

    <!-- Right Column -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-slate-950">
      <div class="w-full max-w-md space-y-8 bg-slate-900/90 p-8 rounded-2xl border border-slate-800 shadow-2xl backdrop-blur-xl">
        <div>
          <div class="flex items-center gap-3 text-emerald-400 font-extrabold text-2xl mb-6">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white shadow-md">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
            </div>
            <span class="text-white">Public<span class="text-emerald-400">Ledger</span></span>
          </div>
          <h2 class="text-3xl font-extrabold text-white tracking-tight">Create your workspace</h2>
          <p class="mt-2 text-sm text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-emerald-400 hover:text-emerald-300 transition-colors">Sign in here</a>
          </p>
        </div>

        @if ($errors->any())
          <div class="bg-rose-500/10 text-rose-400 p-4 rounded-xl border border-rose-500/20 text-sm">
            <ul class="list-disc pl-4 space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="mt-8 space-y-5" action="{{ route('register') }}" method="POST">
          @csrf
          
          <div>
            <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Full Name</label>
            <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Gautam Parmar" class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
          </div>

          <div>
            <label for="workspace_name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Workspace Name</label>
            <input id="workspace_name" name="workspace_name" type="text" required value="{{ old('workspace_name') }}" placeholder="PublicLedger Intelligence Desk" class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
          </div>

          <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Work Email Address</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="analyst@publicledger.in" class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
          </div>

          <div>
            <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password</label>
            <input id="password" name="password" type="password" required class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
          </div>

          <div>
            <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl text-sm shadow-lg shadow-emerald-600/25 transition-all transform active:scale-[0.99]">
              Create Workspace Account
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

</body>
</html>
