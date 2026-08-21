<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — PublicLedger</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#F8FAFC] text-gray-900 min-h-screen flex">
  
  <div class="w-full flex flex-col lg:flex-row min-h-screen">
    <!-- Left Column -->
    <div class="hidden lg:flex lg:w-1/2 bg-indigo-900 text-indigo-100 p-12 flex-col justify-between relative bg-grid-pattern overflow-hidden border-r border-indigo-800">
      <div class="absolute inset-0 bg-indigo-950 opacity-90 z-0"></div>
      
      <div class="relative z-10">
        <a href="/" class="flex items-center gap-3 text-white font-extrabold text-2xl tracking-tight">
          <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
          </div>
          <span class="font-extrabold tracking-tight text-white">Public<span class="text-indigo-400">Ledger</span></span>
        </a>
      </div>

      <div class="relative z-10 my-auto max-w-md">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-800/80 text-indigo-300 text-xs font-semibold mb-6">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Political Data Intelligence Platform
        </div>
        <blockquote class="text-2xl font-light italic leading-relaxed text-white">
          "PublicLedger provides real-time auditability on election affidavits, stock portfolios, and asset shifts across public figures."
        </blockquote>
      </div>

      <div class="relative z-10 text-xs text-indigo-300 flex items-center gap-6">
        <span>© 2026 PublicLedger Platform</span>
        <span>·</span>
        <span>Public Figure Data Intelligence</span>
      </div>
    </div>

    <!-- Right Column -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
      <div class="w-full max-w-md space-y-8 bg-white p-8 rounded-2xl border border-gray-200 shadow-sm">
        <div>
          <div class="flex items-center gap-3 text-indigo-600 font-extrabold text-2xl mb-6">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V10m0 0H8m4 0h4m-4 5h4m-4 0H8"></path></svg>
            </div>
            <span class="text-gray-900">Public<span class="text-indigo-600">Ledger</span></span>
          </div>
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Sign in to your account</h2>
          <p class="mt-2 text-sm text-gray-600">
            Or
            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500">create a workspace account</a>
          </p>
        </div>

        @if ($errors->any())
          <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 text-sm">
            <ul class="list-disc pl-4 space-y-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="mt-8 space-y-5" action="{{ route('login') }}" method="POST">
          @csrf
          
          <div>
            <label for="email" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Work Email Address</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'gautam@parextech.com') }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
          </div>

          <div>
            <div class="flex items-center justify-between mb-2">
              <label for="password" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider">Password</label>
            </div>
            <input id="password" name="password" type="password" autocomplete="current-password" required value="123456" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all">
          </div>

          <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
            <label for="remember" class="ml-2 block text-xs text-gray-600">Remember session for 30 days</label>
          </div>

          <div>
            <button type="submit" class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm shadow-md shadow-indigo-600/20 transition-all">
              Sign In to PublicLedger
            </button>
          </div>
        </form>

        <div class="pt-4 border-t border-gray-100 text-center text-xs text-gray-500">
          Demo login: <span class="text-gray-900 font-medium">gautam@parextech.com</span> / <span class="text-gray-900 font-medium">123456</span>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
