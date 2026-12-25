@extends('admin.layouts.app')

@section('title', 'System Settings & Backup')
@section('breadcrumb', 'System Settings')

@section('content')
  <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">System Maintenance &amp; Database Backup</h1>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
        Monitor website health, storage usage, clear application caches, and generate private SQL backups stored outside the public web root.
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <form method="POST" action="{{ route('admin.system.cache.clear') }}">
        @csrf
        <button type="submit" class="min-h-[44px] px-4 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800">
          Clear Application Caches
        </button>
      </form>
      <form method="POST" action="{{ route('admin.system.backups.create') }}">
        @csrf
        <button type="submit" class="min-h-[44px] px-4 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-semibold">
          + Generate Database Backup
        </button>
      </form>
    </div>
  </div>

  <!-- Health & Storage Diagnostics -->
  <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 dark:divide-charcoal-700">
    <div class="p-5 space-y-1">
      <span class="font-mono text-xs text-slate-500">DATABASE &amp; RUNTIME HEALTH</span>
      <div class="font-semibold text-sm">
        MySQL ({{ $health['database_name'] }}):
        <span class="font-mono {{ $health['database'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600' }}">
          {{ $health['database'] ? 'CONNECTED' : 'ERROR' }}
        </span>
      </div>
      <div class="font-mono text-xs text-slate-500">PHP {{ $health['php_version'] }} / Laravel {{ $health['laravel_version'] }}</div>
    </div>

    <div class="p-5 space-y-1">
      <span class="font-mono text-xs text-slate-500">FILESYSTEM &amp; SYMLINK</span>
      <div class="text-sm font-semibold">
        Public Storage Link:
        <span class="font-mono {{ $health['storage_link'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600' }}">
          {{ $health['storage_link'] ? 'ACTIVE' : 'MISSING' }}
        </span>
      </div>
      <div class="font-mono text-xs text-slate-500">
        Writable: Storage={{ $health['storage_writable'] ? 'YES' : 'NO' }}, Cache={{ $health['cache_writable'] ? 'YES' : 'NO' }}
      </div>
    </div>

    <div class="p-5 space-y-1">
      <span class="font-mono text-xs text-slate-500">STORAGE USAGE</span>
      <div class="text-sm font-semibold font-mono">Media: {{ $health['media_usage'] }} ({{ $health['media_count'] }} files)</div>
      <div class="text-xs font-mono text-slate-500">Protected Backups: {{ $health['backup_usage'] }}</div>
    </div>
  </section>

  <!-- Protected SQL Backup History Table -->
  <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
    <div class="px-5 py-4 border-b border-slate-200 dark:border-charcoal-700 flex items-center justify-between">
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Protected Backup History (storage/app/backups)</h2>
      <span class="font-mono text-xs text-slate-500">Restricted to authenticated admin</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500">
          <tr>
            <th class="px-5 py-3">Backup Filename</th>
            <th class="px-4 py-3">Size</th>
            <th class="px-4 py-3">Created At</th>
            <th class="px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
          @forelse($backups as $b)
            <tr>
              <td class="px-5 py-3.5 font-mono text-xs font-semibold">{{ $b['name'] }}</td>
              <td class="px-4 py-3.5 font-mono text-xs">{{ $b['size'] }}</td>
              <td class="px-4 py-3.5 font-mono text-xs text-slate-500">{{ $b['modified'] }}</td>
              <td class="px-5 py-3.5 text-right">
                <div class="inline-flex items-center gap-2">
                  <a href="{{ route('admin.system.backups.download', $b['name']) }}" class="min-h-[44px] px-3 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800">
                    Download SQL
                  </a>
                  <form method="POST" action="{{ route('admin.system.backups.destroy', $b['name']) }}" onsubmit="return confirm('Delete backup {{ $b['name'] }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="min-h-[44px] px-3 text-xs font-semibold text-rose-600 hover:underline">
                      Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-5 py-8 text-center text-slate-500">
                No database backups generated yet. Click "+ Generate Database Backup" above to create your first snapshot.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
