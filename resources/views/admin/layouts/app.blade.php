<!DOCTYPE html>
<html lang="id" x-data="adminShell" :class="{ 'dark': darkMode }">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Dashboard') | Ahmad Azky Muzaki CMS</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('portfolio/favicon.svg') }}" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-charcoal-950 dark:text-slate-100 font-sans antialiased overflow-x-clip">
  @php
    $navItems = [
      ['label' => 'Overview', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'num' => '01'],
      ['label' => 'Profile', 'route' => 'admin.profile.edit', 'match' => 'admin.profile.*', 'num' => '02'],
      ['label' => 'Journey', 'route' => 'admin.journeys.index', 'match' => 'admin.journeys.*', 'num' => '03'],
      ['label' => 'Projects', 'route' => 'admin.projects.index', 'match' => 'admin.projects.*', 'num' => '04'],
      ['label' => 'Skills & Technologies', 'route' => 'admin.skills.index', 'match' => 'admin.skills.*', 'num' => '05'],
      ['label' => 'Media Library', 'route' => 'admin.media.index', 'match' => 'admin.media.*', 'num' => '06'],
      ['label' => 'Content Pages', 'route' => 'admin.content.index', 'match' => 'admin.content.*', 'num' => '07'],
      ['label' => 'Social Media', 'route' => 'admin.social.index', 'match' => 'admin.social.*', 'num' => '08'],
      ['label' => 'SEO Settings', 'route' => 'admin.seo.index', 'match' => 'admin.seo.*', 'num' => '09'],
      ['label' => 'Appearance', 'route' => 'admin.appearance.edit', 'match' => 'admin.appearance.*', 'num' => '10'],
      ['label' => 'Account & Security', 'route' => 'admin.account.edit', 'match' => 'admin.account.*', 'num' => '11'],
      ['label' => 'System Settings', 'route' => 'admin.system.index', 'match' => 'admin.system.*', 'num' => '12'],
    ];
    $draftProjectCount = \App\Models\Project::where('is_published', false)->count();
    $draftJourneyCount = \App\Models\Journey::where('status', 'draft')->count();
    $pendingAlerts = $draftProjectCount + $draftJourneyCount;
    $globalPreviewUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute('portfolio.preview', now()->addMinutes(60));
  @endphp

  <div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div
      x-cloak
      x-show="sidebarOpen"
      @click="sidebarOpen = false"
      class="fixed inset-0 z-40 bg-black/60 lg:hidden"
      aria-hidden="true"
    ></div>

    <!-- Fixed Viewport Dark Sidebar (Stays completely stationary on desktop scroll) -->
    <aside
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
      class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-charcoal-950 text-slate-200 border-r border-charcoal-700 flex flex-col transition-transform duration-200"
      aria-label="CMS Sidebar Navigation"
    >
      <div class="h-16 px-4 border-b border-charcoal-700 flex items-center justify-between shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-h-[44px]">
          <span class="inline-flex items-center justify-center w-8 h-8 border border-slate-700 bg-charcoal-900 text-sky-400 font-mono text-xs font-bold">
            AZ
          </span>
          <div class="leading-tight">
            <span class="block text-sm font-bold tracking-tight text-white">AZKY CMS</span>
            <span class="block font-mono text-[11px] text-slate-400">PORTFOLIO ENGINE</span>
          </div>
        </a>
        <button
          type="button"
          @click="sidebarOpen = false"
          class="lg:hidden w-11 h-11 min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded border border-charcoal-700 text-slate-400 hover:text-white"
          aria-label="Close Sidebar"
        >
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
            <line x1="6" y1="6" x2="18" y2="18" />
            <line x1="18" y1="6" x2="6" y2="18" />
          </svg>
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto py-3 px-3 space-y-0.5">
        @foreach($navItems as $item)
          @php $active = request()->routeIs($item['match']); @endphp
          <a
            href="{{ route($item['route']) }}"
            class="flex items-center justify-between px-3 min-h-[44px] rounded text-sm font-medium transition-colors {{ $active ? 'bg-sky-500/15 text-sky-300 border-l-2 border-sky-400' : 'text-slate-300 hover:bg-charcoal-800 hover:text-white' }}"
          >
            <span class="flex items-center gap-2.5 truncate">
              <span class="font-mono text-xs {{ $active ? 'text-sky-400' : 'text-slate-500' }}">{{ $item['num'] }}</span>
              <span class="truncate">{{ $item['label'] }}</span>
            </span>
            @if($item['label'] === 'Projects' && $draftProjectCount > 0)
              <span class="font-mono text-[11px] px-1.5 py-0.5 bg-amber-500/20 text-amber-300 rounded">{{ $draftProjectCount }}</span>
            @endif
          </a>
        @endforeach
      </nav>

      <div class="p-4 border-t border-charcoal-700 bg-charcoal-900 shrink-0">
        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
        <div class="font-mono text-[11px] text-slate-400 truncate mb-3">{{ auth()->user()->email }}</div>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button
            type="submit"
            class="w-full min-h-[44px] px-3 py-2 text-xs font-mono font-semibold text-left border border-charcoal-700 rounded bg-charcoal-950 text-slate-300 hover:text-white hover:border-slate-500"
          >
            SIGN OUT SESSION
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Column (Offset by fixed 16rem/w-64 sidebar on lg+) -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
      <!-- Single-Row Sticky Admin Header (Clean on 360px Mobile & Desktop) -->
      <header class="sticky top-0 z-30 bg-white/95 dark:bg-charcoal-900/95 backdrop-blur border-b border-slate-200 dark:border-charcoal-700">
        <div class="h-16 px-3.5 sm:px-8 flex items-center justify-between gap-2">
          <!-- Left: Mobile Hamburger Icon + Truncated Breadcrumb -->
          <div class="flex items-center gap-2.5 min-w-0">
            <button
              type="button"
              @click="sidebarOpen = true; actionsOpen = false"
              class="lg:hidden w-11 h-11 min-h-[44px] min-w-[44px] shrink-0 inline-flex items-center justify-center border border-slate-200 dark:border-charcoal-700 rounded text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-charcoal-800"
              aria-label="Open Sidebar Menu"
            >
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true">
                <line x1="4" y1="7" x2="20" y2="7" />
                <line x1="4" y1="12" x2="20" y2="12" />
                <line x1="4" y1="17" x2="20" y2="17" />
              </svg>
            </button>

            <nav aria-label="Breadcrumb" class="text-xs font-mono text-slate-500 dark:text-slate-400 flex items-center gap-1.5 min-w-0">
              <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline hover:text-slate-900 dark:hover:text-white shrink-0">ADMIN</a>
              <span class="hidden sm:inline shrink-0">/</span>
              <span class="text-slate-900 dark:text-slate-100 font-semibold uppercase truncate">@yield('breadcrumb', 'Overview')</span>
            </nav>
          </div>

          <!-- Right: Desktop Quick Actions + Universal Icon-Only Theme Toggle + Mobile Quick-Actions Toggle -->
          <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- Desktop-only inline actions (md+) -->
            <div class="hidden md:flex items-center gap-2">
              <a
                href="{{ route('admin.projects.index') }}"
                class="min-h-[44px] px-3 inline-flex items-center gap-2 border border-slate-200 dark:border-charcoal-700 rounded text-xs font-mono text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-charcoal-800"
                title="Draft items pending publication"
              >
                <span class="w-2 h-2 rounded-full {{ $pendingAlerts > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                <span>{{ $pendingAlerts > 0 ? $pendingAlerts . ' Drafts' : 'All Published' }}</span>
              </a>

              <a
                href="{{ route('admin.projects.create') }}"
                class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-charcoal-800"
              >
                + New Project
              </a>

              <a
                href="{{ $globalPreviewUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="min-h-[44px] px-3.5 inline-flex items-center rounded text-xs font-semibold bg-sky-600 text-white hover:bg-sky-700"
              >
                Preview Drafts
              </a>

              <a
                href="{{ route('portfolio.home') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800"
              >
                Public Site
              </a>
            </div>

            <!-- Mobile Quick Actions Drawer Toggle (< md) -->
            <button
              type="button"
              @click="actionsOpen = !actionsOpen"
              :aria-expanded="actionsOpen"
              class="md:hidden relative w-11 h-11 min-h-[44px] min-w-[44px] inline-flex items-center justify-center border border-slate-200 dark:border-charcoal-700 rounded text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-charcoal-800"
              aria-label="Toggle quick actions"
            >
              <span class="absolute top-2 right-2 w-2 h-2 rounded-full {{ $pendingAlerts > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
              </svg>
            </button>

            <!-- Icon-Only Sun / Crescent Moon Theme Toggle (Mobile & Desktop) -->
            <button
              type="button"
              @click="toggleTheme()"
              :aria-label="darkMode ? 'Switch admin UI to light mode' : 'Switch admin UI to dark mode'"
              :title="darkMode ? 'Switch admin UI to light mode' : 'Switch admin UI to dark mode'"
              class="w-11 h-11 min-h-[44px] min-w-[44px] inline-flex items-center justify-center border border-slate-200 dark:border-charcoal-700 rounded text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-charcoal-800"
            >
              <!-- Sun icon (shown when darkMode is true) -->
              <svg x-cloak x-show="darkMode" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4.5" />
                <line x1="12" y1="2.5" x2="12" y2="4.5" />
                <line x1="12" y1="19.5" x2="12" y2="21.5" />
                <line x1="5.28" y1="5.28" x2="6.7" y2="6.7" />
                <line x1="17.3" y1="17.3" x2="18.72" y2="18.72" />
                <line x1="2.5" y1="12" x2="4.5" y2="12" />
                <line x1="19.5" y1="12" x2="21.5" y2="12" />
                <line x1="5.28" y1="18.72" x2="6.7" y2="17.3" />
                <line x1="17.3" y1="6.7" x2="18.72" y2="5.28" />
              </svg>
              <!-- Crescent Moon icon (shown when darkMode is false) -->
              <svg x-show="!darkMode" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Collapsible Mobile Quick Actions Panel (< md, only visible when tapped) -->
        <div
          x-cloak
          x-show="actionsOpen"
          @click.outside="actionsOpen = false"
          class="md:hidden border-t border-slate-200 dark:border-charcoal-700 bg-slate-50 dark:bg-charcoal-950 px-3.5 py-3 grid grid-cols-2 gap-2"
        >
          <a
            href="{{ route('admin.projects.index') }}"
            class="min-h-[44px] px-3 inline-flex items-center justify-center gap-2 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-xs font-mono"
          >
            <span class="w-2 h-2 rounded-full {{ $pendingAlerts > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
            <span>{{ $pendingAlerts > 0 ? $pendingAlerts . ' Drafts' : 'All Published' }}</span>
          </a>
          <a
            href="{{ route('admin.projects.create') }}"
            class="min-h-[44px] px-3 inline-flex items-center justify-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-xs font-semibold"
          >
            + New Project
          </a>
          <a
            href="{{ $globalPreviewUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="min-h-[44px] px-3 inline-flex items-center justify-center rounded text-xs font-semibold bg-sky-600 text-white"
          >
            Preview Drafts
          </a>
          <a
            href="{{ route('portfolio.home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="min-h-[44px] px-3 inline-flex items-center justify-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-xs font-semibold"
          >
            Public Site
          </a>
        </div>
      </header>

      <!-- Page Body -->
      <main class="flex-1 p-3.5 sm:p-8 max-w-7xl w-full mx-auto space-y-5 sm:space-y-6">
        @if(session('success'))
          <div role="status" class="border-l-4 border-emerald-600 bg-emerald-50 dark:bg-emerald-950/50 text-emerald-900 dark:text-emerald-200 px-4 py-3 text-sm font-medium">
            {{ session('success') }}
          </div>
        @endif

        @if($errors->any())
          <div role="alert" class="border-l-4 border-rose-600 bg-rose-50 dark:bg-rose-950/50 text-rose-900 dark:text-rose-200 px-4 py-3 text-sm">
            <div class="font-bold mb-1">Please check the submitted fields:</div>
            <ul class="list-disc list-inside space-y-0.5">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
