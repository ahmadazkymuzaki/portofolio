<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>First-Deploy Setup | Ahmad Azky Muzaki Portfolio CMS</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('portfolio/favicon.svg') }}" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-charcoal-950 text-slate-100 font-sans py-10 px-4">
  <main class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <header class="border border-charcoal-700 bg-charcoal-900 p-6 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <span class="inline-flex items-center justify-center w-10 h-10 border border-slate-700 bg-charcoal-950 text-sky-400 font-mono text-sm font-bold">
          AZ
        </span>
        <div>
          <h1 class="text-xl font-bold tracking-tight text-white">One-Time First-Deploy Installer</h1>
          <p class="font-mono text-xs text-slate-400">AHMAD AZKY MUZAKI PORTFOLIO CMS // AAPANEL READY</p>
        </div>
      </div>
      <span class="font-mono text-xs px-3 py-1.5 border border-sky-500/40 bg-sky-500/10 text-sky-300 rounded">
        SINGLE-RUN SETUP
      </span>
    </header>

    @if($errors->any())
      <div role="alert" class="border-l-4 border-rose-500 bg-rose-950/70 text-rose-200 p-4 text-sm">
        <div class="font-bold mb-1">Setup could not proceed:</div>
        <ul class="list-disc list-inside space-y-0.5 text-xs">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Left Column: Environment & aaPanel Readiness Diagnostics -->
      <section class="lg:col-span-5 border border-charcoal-700 bg-charcoal-900 p-6 space-y-4">
        <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-sky-400 border-b border-charcoal-700 pb-2">
          1. Server &amp; aaPanel Diagnostics
        </h2>

        <ul class="divide-y divide-charcoal-700 text-xs">
          @foreach($checks['requirements'] as $req)
            <li class="py-2.5 flex items-center justify-between gap-2">
              <span class="text-slate-200">{{ $req['label'] }}</span>
              <span class="font-mono font-bold px-2 py-0.5 rounded {{ $req['ok'] ? 'bg-emerald-950 text-emerald-300 border border-emerald-700' : 'bg-rose-950 text-rose-300 border border-rose-700' }}">
                {{ $req['ok'] ? 'OK' : 'FIX' }}
              </span>
            </li>
          @endforeach
        </ul>

        <div class="pt-3 border-t border-charcoal-700 space-y-2 text-xs">
          <div class="font-mono text-[11px] text-slate-400 uppercase">aaPanel Compatibility Notes</div>
          @foreach($checks['advisories'] as $adv)
            <div class="p-2.5 bg-charcoal-950 border border-charcoal-700 rounded">
              <div class="font-semibold text-slate-200">{{ $adv['label'] }}</div>
              <div class="font-mono text-[11px] text-slate-400 mt-0.5">{{ $adv['status'] }}</div>
            </div>
          @endforeach
        </div>

        <p class="text-xs text-slate-400 leading-relaxed pt-2">
          After installation finishes, a permanent lock file (<code class="font-mono text-slate-200">storage/installed.lock</code>) is written and this <code class="font-mono text-slate-200">/install</code> URL immediately returns <code class="font-mono text-slate-200">404</code>.
        </p>
      </section>

      <!-- Right Column: Configuration, MySQL & First Admin Form -->
      <form method="POST" action="{{ route('install.store') }}" class="lg:col-span-7 border border-charcoal-700 bg-charcoal-900 p-6 space-y-6">
        @csrf

        <!-- Site Configuration -->
        <div class="space-y-4">
          <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-sky-400 border-b border-charcoal-700 pb-2">
            2. Site &amp; Domain Settings
          </h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="app_name" class="block text-xs font-semibold text-slate-200 mb-1">Website / Brand Name</label>
              <input id="app_name" name="app_name" type="text" required value="{{ old('app_name', 'Ahmad Azky Muzaki') }}" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white" />
            </div>
            <div>
              <label for="app_env" class="block text-xs font-semibold text-slate-200 mb-1">Deployment Mode</label>
              <select id="app_env" name="app_env" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white">
                <option value="production" @selected(old('app_env', 'production') === 'production')>Production (aaPanel Live Server)</option>
                <option value="local" @selected(old('app_env') === 'local')>Local Development</option>
              </select>
            </div>
          </div>
          <div>
            <label for="app_url" class="block text-xs font-semibold text-slate-200 mb-1">Public Site URL</label>
            <input id="app_url" name="app_url" type="url" required value="{{ old('app_url', $detectedUrl) }}" placeholder="https://yourdomain.com" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
          </div>
        </div>

        <!-- MySQL Database Credentials -->
        <div class="space-y-4">
          <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-sky-400 border-b border-charcoal-700 pb-2">
            3. MySQL Database (From aaPanel &gt; Databases)
          </h2>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
              <label for="db_host" class="block text-xs font-semibold text-slate-200 mb-1">Database Host</label>
              <input id="db_host" name="db_host" type="text" required value="{{ old('db_host', '127.0.0.1') }}" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
            <div>
              <label for="db_port" class="block text-xs font-semibold text-slate-200 mb-1">Port</label>
              <input id="db_port" name="db_port" type="number" required value="{{ old('db_port', '3306') }}" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label for="db_database" class="block text-xs font-semibold text-slate-200 mb-1">Database Name</label>
              <input id="db_database" name="db_database" type="text" required value="{{ old('db_database', 'azky_portfolio_cms') }}" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
            <div>
              <label for="db_username" class="block text-xs font-semibold text-slate-200 mb-1">Database Username</label>
              <input id="db_username" name="db_username" type="text" required value="{{ old('db_username') }}" placeholder="azky_db_user" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
            <div>
              <label for="db_password" class="block text-xs font-semibold text-slate-200 mb-1">Database Password</label>
              <input id="db_password" name="db_password" type="password" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
          </div>
        </div>

        <!-- First Admin Account -->
        <div class="space-y-4">
          <h2 class="text-xs font-mono font-bold uppercase tracking-wider text-sky-400 border-b border-charcoal-700 pb-2">
            4. Primary Administrator Account
          </h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="admin_name" class="block text-xs font-semibold text-slate-200 mb-1">Administrator Name</label>
              <input id="admin_name" name="admin_name" type="text" required value="{{ old('admin_name', 'Ahmad Azky Muzaki') }}" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white" />
            </div>
            <div>
              <label for="admin_email" class="block text-xs font-semibold text-slate-200 mb-1">Administrator Email</label>
              <input id="admin_email" name="admin_email" type="email" required value="{{ old('admin_email') }}" placeholder="azky@mediatech.id" class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm font-mono text-white" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="admin_password" class="block text-xs font-semibold text-slate-200 mb-1">Password (Min 8 chars)</label>
              <input id="admin_password" name="admin_password" type="password" required class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white" />
            </div>
            <div>
              <label for="admin_password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1">Confirm Password</label>
              <input id="admin_password_confirmation" name="admin_password_confirmation" type="password" required class="w-full min-h-[44px] px-3 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white" />
            </div>
          </div>

          <label for="seed_portfolio" class="inline-flex items-center gap-2.5 text-xs text-slate-200 min-h-[44px]">
            <input id="seed_portfolio" name="seed_portfolio" type="checkbox" value="1" checked class="w-4 h-4 accent-sky-500" />
            <span>Populate initial Ahmad Azky Muzaki profile, 4 timeline entries, 5 projects, and technology stack</span>
          </label>
        </div>

        <button
          type="submit"
          @disabled(! $allPassed)
          class="w-full min-h-[44px] px-5 py-3 bg-sky-500 hover:bg-sky-400 text-slate-950 font-bold text-sm rounded transition-colors"
        >
          Run First-Time Installation &amp; Lock Wizard
        </button>
      </form>
    </div>
  </main>
</body>
</html>
