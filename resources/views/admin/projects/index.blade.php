@extends('admin.layouts.app')

@section('title', 'Project Management')
@section('breadcrumb', 'Projects')

@section('content')
  <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Project Management</h1>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
        Manage portfolio case studies, drafts, galleries, and display ordering. Draft projects remain hidden from public visitors.
      </p>
    </div>
    <div class="flex flex-wrap gap-2">
      <button type="submit" form="projectReorderForm" class="min-h-[44px] px-4 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800">
        Save Display Order
      </button>
      <a href="{{ route('admin.projects.create') }}" class="min-h-[44px] px-4 inline-flex items-center bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded">
        + Create Project
      </a>
    </div>
  </div>

  <form id="projectReorderForm" method="POST" action="{{ route('admin.projects.reorder') }}">
    @csrf
  </form>

  <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500">
        <tr>
          <th class="px-4 py-3 w-20">Order</th>
          <th class="px-4 py-3">Project &amp; Slug</th>
          <th class="px-4 py-3">Project Status</th>
          <th class="px-4 py-3">Visibility</th>
          <th class="px-4 py-3">Featured</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
        @forelse($projects as $proj)
          <tr>
            <td class="px-4 py-3.5">
              <input
                type="number"
                name="orders[{{ $proj->id }}]"
                form="projectReorderForm"
                value="{{ $proj->display_order }}"
                aria-label="Display order for {{ $proj->title }}"
                class="w-16 min-h-[44px] px-2 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded font-mono text-xs"
              />
            </td>
            <td class="px-4 py-3.5">
              <div class="font-semibold">{{ $proj->title }}</div>
              <div class="text-xs font-mono text-slate-500">/{{ $proj->slug }}</div>
            </td>
            <td class="px-4 py-3.5 font-mono text-xs">{{ $proj->project_status }}</td>
            <td class="px-4 py-3.5">
              <span class="inline-block px-2 py-0.5 text-xs font-mono rounded {{ $proj->is_published ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                {{ $proj->is_published ? 'Published' : 'Draft' }}
              </span>
            </td>
            <td class="px-4 py-3.5 font-mono text-xs">
              {{ $proj->is_featured ? 'Featured' : 'Standard' }}
            </td>
            <td class="px-4 py-3.5 text-right">
              <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                <form method="POST" action="{{ route('admin.projects.toggle', $proj) }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="min-h-[44px] px-2.5 text-xs font-semibold border border-slate-200 dark:border-charcoal-700 rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
                    {{ $proj->is_published ? 'Set Draft' : 'Publish' }}
                  </button>
                </form>
                <a
                  href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('portfolio.project.preview', now()->addMinutes(60), ['project' => $proj->slug]) }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="min-h-[44px] px-2.5 inline-flex items-center text-xs font-semibold border border-slate-200 dark:border-charcoal-700 rounded hover:bg-slate-100 dark:hover:bg-charcoal-800"
                >
                  Preview
                </a>
                <a href="{{ route('admin.projects.edit', $proj) }}" class="min-h-[44px] px-2.5 inline-flex items-center text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                  Edit
                </a>
                <form method="POST" action="{{ route('admin.projects.destroy', $proj) }}" onsubmit="return confirm('Delete project {{ addslashes($proj->title) }}?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="min-h-[44px] px-2.5 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:underline">
                    Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-5 py-8 text-center text-slate-500">No projects available.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>
@endsection
