@extends('admin.layouts.app')

@section('title', 'Skills & Technologies')
@section('breadcrumb', 'Skills & Technologies')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Skills &amp; Technologies</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Manage technology groups and items rendered on the Typographic Technology Wall. Uses descriptive context labels instead of unverified percentages.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Add Skill & Category Forms -->
    <div class="lg:col-span-4 space-y-6">
      <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2 mb-4">
          Add Technology Item
        </h2>
        <form method="POST" action="{{ route('admin.skills.store') }}" class="space-y-4">
          @csrf
          <div>
            <label for="skill_category_id" class="block text-xs font-semibold mb-1">Category</label>
            <select id="skill_category_id" name="skill_category_id" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="skill_name" class="block text-xs font-semibold mb-1">Technology Name</label>
            <input id="skill_name" name="name" type="text" required placeholder="e.g. Redis / WireGuard" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="icon_code" class="block text-xs font-semibold mb-1">Monogram Code</label>
              <input id="icon_code" name="icon_code" type="text" placeholder="WG" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
            </div>
            <div>
              <label for="proficiency_label" class="block text-xs font-semibold mb-1">Context Label</label>
              <input id="proficiency_label" name="proficiency_label" type="text" placeholder="Core Stack" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
            </div>
          </div>
          <div>
            <label for="skill_media_id" class="block text-xs font-semibold mb-1">Optional Logo from Media</label>
            <select id="skill_media_id" name="media_id" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
              <option value="">-- Typographic Only --</option>
              @foreach($mediaItems as $m)
                <option value="{{ $m->id }}">{{ $m->title }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="skill_desc" class="block text-xs font-semibold mb-1">Short Note (Optional)</label>
            <input id="skill_desc" name="description" type="text" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <label for="skill_visible" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
            <input id="skill_visible" name="is_visible" type="checkbox" value="1" checked class="w-4 h-4 accent-sky-600" />
            <span>Visible on frontend</span>
          </label>
          <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
            Add Technology
          </button>
        </form>
      </section>

      <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2 mb-4">
          Add Category Group
        </h2>
        <form method="POST" action="{{ route('admin.skills.categories.store') }}" class="space-y-3">
          @csrf
          <div>
            <label for="cat_name" class="block text-xs font-semibold mb-1">Category Name</label>
            <input id="cat_name" name="name" type="text" required placeholder="e.g. DevOps" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <button type="submit" class="w-full min-h-[44px] px-4 py-2 border border-slate-300 dark:border-charcoal-700 text-sm font-semibold rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
            Save Category
          </button>
        </form>
      </section>
    </div>

    <!-- Grouped Skills Tables -->
    <div class="lg:col-span-8 space-y-6">
      @foreach($categories as $cat)
        <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
          <div class="px-5 py-3.5 border-b border-slate-200 dark:border-charcoal-700 flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase font-mono tracking-wider">{{ $cat->name }} ({{ $cat->skills->count() }})</h2>
            <span class="font-mono text-xs text-slate-500">Order #{{ $cat->display_order }}</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
              <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500">
                <tr>
                  <th class="px-4 py-2.5">Technology</th>
                  <th class="px-4 py-2.5">Context Label</th>
                  <th class="px-4 py-2.5">Order</th>
                  <th class="px-4 py-2.5">Visibility</th>
                  <th class="px-4 py-2.5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
                @forelse($cat->skills as $sk)
                  <tr>
                    <td class="px-4 py-3 font-semibold">
                      {{ $sk->name }}
                      @if($sk->icon_code)
                        <span class="ml-1 font-mono text-xs text-slate-500">[{{ $sk->icon_code }}]</span>
                      @endif
                    </td>
                    <td class="px-4 py-3 text-xs font-mono text-slate-600 dark:text-slate-400">{{ $sk->proficiency_label ?: '-' }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $sk->display_order }}</td>
                    <td class="px-4 py-3">
                      <span class="inline-block px-2 py-0.5 text-xs font-mono rounded {{ $sk->is_visible ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-700 dark:bg-charcoal-800 dark:text-slate-400' }}">
                        {{ $sk->is_visible ? 'Visible' : 'Hidden' }}
                      </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <div class="inline-flex items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.skills.toggle', $sk) }}">
                          @csrf
                          @method('PATCH')
                          <button type="submit" class="min-h-[44px] px-2.5 text-xs font-semibold border border-slate-200 dark:border-charcoal-700 rounded">
                            {{ $sk->is_visible ? 'Hide' : 'Show' }}
                          </button>
                        </form>
                        <form method="POST" action="{{ route('admin.skills.destroy', $sk) }}" onsubmit="return confirm('Remove {{ addslashes($sk->name) }}?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="min-h-[44px] px-2.5 text-xs font-semibold text-rose-600 hover:underline">
                            Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-4 py-5 text-center text-slate-500 text-xs">No technologies in this category.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      @endforeach
    </div>
  </div>
@endsection
