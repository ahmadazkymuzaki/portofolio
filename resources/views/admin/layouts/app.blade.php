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
<body class="bg-slate-50 text-slate-900 dark:bg-charcoal-950 dark:text-slate-100 font-sans antialiased">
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
    <!-- Mobile Backdrop -->
    <div
      x-cloak
      x-show="sidebarOpen"
      @click="sidebarOpen = false"
      class="fixed inset-0 z-40 bg-black/60 lg:hidden"
      aria-hidden="true"
    ></div>

    <!-- Dark Sidebar (Always Dark Architectural Swiss Style) -->
    <aside
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
      class="fixed inset-y-0 left-0 z-50 w-64 bg-charcoal-950 text-slate-200 border-r border-charcoal-700 flex flex-col transition-transform duration-200 lg:static lg:shrink-0"
      aria-label="CMS Sidebar Navigation"
    >
      <div class="h-16 px-5 border-b border-charcoal-700 flex items-center justify-between">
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
          class="lg:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center text-slate-400 hover:text-white"
          aria-label="Close Sidebar"
        >
          Close
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        @foreach($navItems as $item)
          @php $active = request()->routeIs($item['match']); @endphp
          <a
            href="{{ route($item['route']) }}"
            class="flex items-center justify-between px-3 min-h-[44px] rounded text-sm font-medium transition-colors {{ $active ? 'bg-sky-500/15 text-sky-300 border-l-2 border-sky-400' : 'text-slate-300 hover:bg-charcoal-800 hover:text-white' }}"
          >
            <span class="flex items-center gap-2.5">
              <span class="font-mono text-xs {{ $active ? 'text-sky-400' : 'text-slate-500' }}">{{ $item['num'] }}</span>
              <span>{{ $item['label'] }}</span>
            </span>
            @if($item['label'] === 'Projects' && $draftProjectCount > 0)
              <span class="font-mono text-[11px] px-1.5 py-0.5 bg-amber-500/20 text-amber-300 rounded">{{ $draftProjectCount }}</span>
            @endif
          </a>
        @endforeach
      </nav>

      <div class="p-4 border-t border-charcoal-700 bg-charcoal-900">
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

    <!-- Main Content Column -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar: Breadcrumb, Quick Actions, Notification Indicator, Theme Toggle -->
      <header class="sticky top-0 z-30 bg-white/95 dark:bg-charcoal-900/95 backdrop-blur border-b border-slate-200 dark:border-charcoal-700 px-4 sm:px-8 py-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <button
              type="button"
              @click="sidebarOpen = true"
              class="lg:hidden min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-semibold"
              aria-label="Open Navigation Menu"
            >
              MENU
            </button>
            <nav aria-label="Breadcrumb" class="text-xs font-mono text-slate-500 dark:text-slate-400 flex items-center gap-2">
              <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 dark:hover:text-white">ADMIN</a>
              <span>/</span>
              <span class="text-slate-900 dark:text-slate-100 font-semibold uppercase">@yield('breadcrumb', 'Overview')</span>
            </nav>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <!-- Notification Indicator (Real Draft/Status Alerts) -->
            <a
              href="{{ route('admin.projects.index') }}"
              class="min-h-[44px] px-3 inline-flex items-center gap-2 border border-slate-200 dark:border-charcoal-700 rounded text-xs font-mono text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-charcoal-800"
              title="Draft items pending publication"
            >
              <span class="w-2 h-2 rounded-full {{ $pendingAlerts > 0 ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
              <span>{{ $pendingAlerts > 0 ? $pendingAlerts . ' Drafts' : 'All Published' }}</span>
            </a>

            <!-- Quick Action: New Project -->
            <a
              href="{{ route('admin.projects.create') }}"
              class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-charcoal-800"
            >
              + New Project
            </a>

            <!-- Signed Draft Preview & Public Site -->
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

            <!-- Admin Dark/Light Toggle -->
            <button
              type="button"
              @click="toggleTheme()"
              class="min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800"
            >
              <span x-text="darkMode ? 'UI: Dark' : 'UI: Light'">UI: Light</span>
            </button>
          </div>
        </div>
      </header>

      <!-- Page Body -->
      <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-6">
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
