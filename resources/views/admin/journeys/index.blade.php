@extends('admin.layouts.app')

@section('title', 'Journey Timeline')
@section('breadcrumb', 'Journey')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Journey Timeline Management</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Create, reorder, and publish milestones. Published entries automatically update the interactive timeline on the public website.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Add New Milestone Form -->
    <section class="lg:col-span-4 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6">
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2 mb-4">
        Add Journey Entry
      </h2>
      <form method="POST" action="{{ route('admin.journeys.store') }}" class="space-y-4">
        @csrf
        <div>
          <label for="year_range" class="block text-xs font-semibold mb-1">Year or Date Range</label>
          <input id="year_range" name="year_range" type="text" required value="{{ old('year_range') }}" placeholder="e.g. 2025 - Present" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
        <div>
          <label for="title" class="block text-xs font-semibold mb-1">Milestone Title</label>
          <input id="title" name="title" type="text" required value="{{ old('title') }}" placeholder="e.g. Expanding Horizons" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label for="category" class="block text-xs font-semibold mb-1">Category</label>
            <select id="category" name="category" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
              @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="status" class="block text-xs font-semibold mb-1">Status</label>
            <select id="status" name="status" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>
        <div>
          <label for="display_order" class="block text-xs font-semibold mb-1">Display Order</label>
          <input id="display_order" name="display_order" type="number" min="0" value="{{ old('display_order', $journeys->count() + 1) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
        <div>
          <label for="description" class="block text-xs font-semibold mb-1">Description (One point per line)</label>
          <textarea id="description" name="description" rows="4" required class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('description') }}</textarea>
        </div>
        <label for="is_featured" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
          <input id="is_featured" name="is_featured" type="checkbox" value="1" class="w-4 h-4 accent-sky-600" />
          <span>Mark as featured milestone</span>
        </label>
        <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
          Create Timeline Entry
        </button>
      </form>
    </section>

    <!-- Timeline Table & Reorder -->
    <section class="lg:col-span-8 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
      <form id="journeyReorderForm" method="POST" action="{{ route('admin.journeys.reorder') }}">
        @csrf
      </form>
      <div class="px-5 py-4 border-b border-slate-200 dark:border-charcoal-700 flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Timeline Entries ({{ $journeys->count() }})</h2>
        <button type="submit" form="journeyReorderForm" class="min-h-[44px] px-3.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800">
          Save Display Order
        </button>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500">
            <tr>
              <th class="px-4 py-3 w-20">Order</th>
              <th class="px-4 py-3">Period &amp; Title</th>
              <th class="px-4 py-3">Category</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
            @forelse($journeys as $j)
              <tr>
                <td class="px-4 py-3">
                  <input
                    type="number"
                    name="orders[{{ $j->id }}]"
                    form="journeyReorderForm"
                    value="{{ $j->display_order }}"
                    aria-label="Order for {{ $j->title }}"
                    class="w-16 min-h-[44px] px-2 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded font-mono text-xs"
                  />
                </td>
                <td class="px-4 py-3">
                  <div class="font-mono text-xs text-sky-600 dark:text-sky-400">{{ $j->year_range }}</div>
                  <div class="font-semibold">{{ $j->title }}</div>
                </td>
                <td class="px-4 py-3 text-xs font-mono">{{ $j->category }}</td>
                <td class="px-4 py-3">
                  <span class="inline-block px-2 py-0.5 text-xs font-mono rounded {{ $j->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' }}">
                    {{ ucfirst($j->status) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-1">
                    <form method="POST" action="{{ route('admin.journeys.toggle', $j) }}">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="min-h-[44px] px-2.5 text-xs font-semibold border border-slate-200 dark:border-charcoal-700 rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
                        {{ $j->status === 'published' ? 'Unpublish' : 'Publish' }}
                      </button>
                    </form>
                    <a href="{{ route('admin.journeys.edit', $j) }}" class="min-h-[44px] px-2.5 inline-flex items-center text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                      Edit
                    </a>
                    <form method="POST" action="{{ route('admin.journeys.destroy', $j) }}" onsubmit="return confirm('Delete this timeline entry?');">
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
                <td colspan="5" class="px-5 py-8 text-center text-slate-500">No timeline entries found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection
