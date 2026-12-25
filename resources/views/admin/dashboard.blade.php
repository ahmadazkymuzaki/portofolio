@extends('admin.layouts.app')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')

@section('content')
  <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 dark:border-charcoal-700 pb-5">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">System Overview</h1>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
        Real-time inventory of published content, drafts, media files, and recent administrative changes.
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a href="{{ $signedPreviewUrl }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 inline-flex items-center bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded">
        Open Signed Draft Preview
      </a>
      <a href="{{ route('admin.profile.edit') }}" class="min-h-[44px] px-4 inline-flex items-center border border-slate-300 dark:border-charcoal-700 text-xs font-semibold rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
        Edit Profile
      </a>
    </div>
  </div>

  <!-- Clean Architectural Summary Strip (Shared 1px borders, clean 1-col on narrow mobile) -->
  <section aria-label="Content Summary Metrics" class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-charcoal-700">
    <div class="p-4 sm:p-5">
      <span class="block font-mono text-xs text-slate-500 dark:text-slate-400">PROJECTS (TOTAL / LIVE / DRAFT)</span>
      <div class="mt-2 text-2xl font-bold font-mono">
        {{ $totalProjects }}
        <span class="text-sm font-normal text-slate-500">({{ $publishedProjects }} live, {{ $draftProjects }} draft)</span>
      </div>
    </div>
    <div class="p-5">
      <span class="block font-mono text-xs text-slate-500 dark:text-slate-400">JOURNEY TIMELINE ENTRIES</span>
      <div class="mt-2 text-2xl font-bold font-mono">{{ $totalJourneys }}</div>
    </div>
    <div class="p-5">
      <span class="block font-mono text-xs text-slate-500 dark:text-slate-400">SKILLS &amp; MEDIA ASSETS</span>
      <div class="mt-2 text-2xl font-bold font-mono">
        {{ $totalSkills }} <span class="text-sm font-normal text-slate-500">skills / {{ $totalMedia }} files</span>
      </div>
    </div>
    <div class="p-5">
      <span class="block font-mono text-xs text-slate-500 dark:text-slate-400">WEBSITE STATUS &amp; LAST UPDATE</span>
      <div class="mt-2 flex items-center gap-2">
        <span class="inline-block w-2.5 h-2.5 rounded-full {{ $websiteStatus === 'online' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
        <span class="text-sm font-bold uppercase font-mono">{{ $websiteStatus }}</span>
      </div>
      <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-mono">
        {{ $lastUpdate ? $lastUpdate->format('Y-m-d H:i') : 'No updates yet' }}
      </div>
    </div>
  </section>

  <!-- Quick Edit Shortcuts -->
  <section aria-label="Quick Edit Shortcuts" class="flex flex-wrap gap-2">
    <a href="{{ route('admin.projects.create') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 text-xs font-semibold rounded hover:border-sky-500">
      + Add Featured Project
    </a>
    <a href="{{ route('admin.journeys.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 text-xs font-semibold rounded hover:border-sky-500">
      Manage Journey Timeline
    </a>
    <a href="{{ route('admin.media.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 text-xs font-semibold rounded hover:border-sky-500">
      Upload Media Assets
    </a>
    <a href="{{ route('admin.social.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 text-xs font-semibold rounded hover:border-sky-500">
      Update Contact &amp; Social Links
    </a>
    <a href="{{ route('admin.system.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 text-xs font-semibold rounded hover:border-sky-500">
      Database Backup &amp; Cache
    </a>
  </section>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Recently Updated Projects Table -->
    <section class="lg:col-span-7 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
      <div class="px-5 py-4 border-b border-slate-200 dark:border-charcoal-700 flex items-center justify-between">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Recently Updated Projects</h2>
        <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
          View All Projects
        </a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500 dark:text-slate-400">
            <tr>
              <th class="px-5 py-3">Project</th>
              <th class="px-4 py-3">Stage</th>
              <th class="px-4 py-3">Visibility</th>
              <th class="px-5 py-3 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
            @forelse($recentProjects as $proj)
              <tr>
                <td class="px-5 py-3.5">
                  <div class="font-semibold">{{ $proj->title }}</div>
                  <div class="text-xs text-slate-500 font-mono">/{{ $proj->slug }}</div>
                </td>
                <td class="px-4 py-3.5 font-mono text-xs">{{ $proj->project_status }}</td>
                <td class="px-4 py-3.5">
                  <span class="inline-block px-2 py-0.5 text-xs font-mono rounded {{ $proj->is_published ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                    {{ $proj->is_published ? 'Published' : 'Draft' }}
                  </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                  <a href="{{ route('admin.projects.edit', $proj) }}" class="inline-flex items-center min-h-[44px] px-3 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                    Edit
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-6 text-center text-slate-500">No projects recorded yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <!-- Recent Activity Audit Log -->
    <section class="lg:col-span-5 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
      <div class="px-5 py-4 border-b border-slate-200 dark:border-charcoal-700">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Recent Audit Activity</h2>
      </div>
      <ul class="divide-y divide-slate-200 dark:divide-charcoal-700 text-sm">
        @forelse($recentActivities as $log)
          <li class="px-5 py-3.5">
            <div class="flex items-center justify-between gap-2 text-xs font-mono text-slate-500 dark:text-slate-400">
              <span>{{ $log->module }}</span>
              <span>{{ $log->created_at->format('Y-m-d H:i') }}</span>
            </div>
            <div class="mt-1 text-slate-800 dark:text-slate-200">{{ $log->description }}</div>
          </li>
        @empty
          <li class="px-5 py-6 text-center text-slate-500">No activity recorded yet.</li>
        @endforelse
      </ul>
    </section>
  </div>
@endsection
