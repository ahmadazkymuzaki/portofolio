<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Administrator Sign In | Ahmad Azky Muzaki CMS</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('portfolio/favicon.svg') }}" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-charcoal-950 text-slate-100 font-sans flex items-center justify-center p-4">
  <main class="w-full max-w-md border border-charcoal-700 bg-charcoal-900 p-8">
    <div class="flex items-center gap-3 pb-6 mb-6 border-b border-charcoal-700">
      <span class="inline-flex items-center justify-center w-9 h-9 border border-slate-700 bg-charcoal-950 text-sky-400 font-mono text-sm font-bold">
        AZ
      </span>
      <div>
        <h1 class="text-lg font-bold tracking-tight text-white">Ahmad Azky Muzaki CMS</h1>
        <p class="font-mono text-xs text-slate-400">ADMINISTRATOR AUTHENTICATION</p>
      </div>
    </div>

    @if(session('success'))
      <div role="status" class="mb-5 border-l-4 border-emerald-500 bg-emerald-950/60 text-emerald-200 px-3.5 py-2.5 text-xs">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div role="alert" class="mb-5 border-l-4 border-rose-500 bg-rose-950/60 text-rose-200 px-3.5 py-2.5 text-xs">
        @foreach($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
      @csrf
      <div>
        <label for="email" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-1.5">
          Administrator Email
        </label>
        <input
          id="email"
          name="email"
          type="email"
          value="{{ old('email') }}"
          required
          autofocus
          autocomplete="username"
          class="w-full min-h-[44px] px-3.5 py-2.5 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white focus:border-sky-400"
          placeholder="admin@azkymuzaki.local"
        />
      </div>

      <div>
        <label for="password" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-1.5">
          Password
        </label>
        <input
          id="password"
          name="password"
          type="password"
          required
          autocomplete="current-password"
          class="w-full min-h-[44px] px-3.5 py-2.5 bg-charcoal-950 border border-charcoal-700 rounded text-sm text-white focus:border-sky-400"
        />
      </div>

      <div class="flex items-center justify-between text-xs">
        <label for="remember" class="inline-flex items-center gap-2 text-slate-300 min-h-[44px]">
          <input id="remember" name="remember" type="checkbox" value="1" class="w-4 h-4 accent-sky-500" />
          <span>Keep session active</span>
        </label>
        <a href="{{ route('portfolio.home') }}" class="text-sky-400 hover:underline min-h-[44px] inline-flex items-center">
          Return to Public Portfolio
        </a>
      </div>

      <button
        type="submit"
        class="w-full min-h-[44px] px-4 py-2.5 bg-sky-500 hover:bg-sky-400 text-slate-950 font-bold text-sm rounded transition-colors"
      >
        Sign In to Dashboard
      </button>
    </form>
  </main>
</body>
</html>
