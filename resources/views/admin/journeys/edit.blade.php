@extends('admin.layouts.app')

@section('title', 'Edit Journey Entry')
@section('breadcrumb', 'Journey / Edit')

@section('content')
  <div class="flex items-center justify-between border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Edit Journey Entry</h1>
    <a href="{{ route('admin.journeys.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold">
      Back to Timeline
    </a>
  </div>

  <form method="POST" action="{{ route('admin.journeys.update', $journey) }}" class="max-w-2xl border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-4">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="year_range" class="block text-xs font-semibold mb-1">Year or Date Range</label>
        <input id="year_range" name="year_range" type="text" required value="{{ old('year_range', $journey->year_range) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <div>
        <label for="display_order" class="block text-xs font-semibold mb-1">Display Order</label>
        <input id="display_order" name="display_order" type="number" min="0" required value="{{ old('display_order', $journey->display_order) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
    </div>

    <div>
      <label for="title" class="block text-xs font-semibold mb-1">Milestone Title</label>
      <input id="title" name="title" type="text" required value="{{ old('title', $journey->title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="category" class="block text-xs font-semibold mb-1">Category</label>
        <select id="category" name="category" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
          @foreach($categories as $cat)
            <option value="{{ $cat }}" @selected(old('category', $journey->category) === $cat)>{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="status" class="block text-xs font-semibold mb-1">Publication Status</label>
        <select id="status" name="status" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
          <option value="published" @selected(old('status', $journey->status) === 'published')>Published</option>
          <option value="draft" @selected(old('status', $journey->status) === 'draft')>Draft</option>
        </select>
      </div>
    </div>

    <div>
      <label for="description" class="block text-xs font-semibold mb-1">Description Points (One per line)</label>
      <textarea id="description" name="description" rows="6" required class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('description', $journey->description) }}</textarea>
    </div>

    <label for="is_featured" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
      <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $journey->is_featured)) class="w-4 h-4 accent-sky-600" />
      <span>Featured timeline milestone</span>
    </label>

    <div class="pt-2">
      <button type="submit" class="min-h-[44px] px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
        Update Journey Entry
      </button>
    </div>
  </form>
@endsection
