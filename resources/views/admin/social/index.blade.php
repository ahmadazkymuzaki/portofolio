@extends('admin.layouts.app')

@section('title', 'Social Media & Contact')
@section('breadcrumb', 'Social Media')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Social Media &amp; Contact Channels</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Only channels that are marked active AND have a valid URL filled in will be rendered on the public Contact section. Empty channels stay hidden.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <section class="lg:col-span-4 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6">
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2 mb-4">
        Add Channel
      </h2>
      <form method="POST" action="{{ route('admin.social.store') }}" class="space-y-4">
        @csrf
        <div>
          <label for="platform" class="block text-xs font-semibold mb-1">Platform Name</label>
          <input id="platform" name="platform" type="text" required placeholder="e.g. YouTube / Telegram" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="label" class="block text-xs font-semibold mb-1">Display Label</label>
          <input id="label" name="label" type="text" required placeholder="Official Channel" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="display_value" class="block text-xs font-semibold mb-1">Visible Handle / Address</label>
          <input id="display_value" name="display_value" type="text" placeholder="@azkymuzaki or email" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="url" class="block text-xs font-semibold mb-1">Target URL (https:// or mailto:)</label>
          <input id="url" name="url" type="text" placeholder="https://..." class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
        <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
          Add Social Channel
        </button>
      </form>
    </section>

    <section class="lg:col-span-8 space-y-4">
      @foreach($links as $link)
        <div class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-5">
          <form method="POST" action="{{ route('admin.social.update', $link) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @csrf
            @method('PUT')
            <div class="sm:col-span-2">
              <label for="ord_{{ $link->id }}" class="block text-[11px] font-mono text-slate-500 mb-1">Order</label>
              <input id="ord_{{ $link->id }}" name="display_order" type="number" min="0" value="{{ $link->display_order }}" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-mono" />
            </div>
            <div class="sm:col-span-3">
              <label for="plat_{{ $link->id }}" class="block text-[11px] font-mono text-slate-500 mb-1">Platform</label>
              <input id="plat_{{ $link->id }}" name="platform" type="text" required value="{{ $link->platform }}" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-semibold" />
              <input type="hidden" name="label" value="{{ $link->label }}" />
            </div>
            <div class="sm:col-span-3">
              <label for="val_{{ $link->id }}" class="block text-[11px] font-mono text-slate-500 mb-1">Handle / Text</label>
              <input id="val_{{ $link->id }}" name="display_value" type="text" value="{{ $link->display_value }}" placeholder="Display text" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs" />
            </div>
            <div class="sm:col-span-4">
              <label for="url_{{ $link->id }}" class="block text-[11px] font-mono text-slate-500 mb-1">URL ({{ $link->url ? 'Publicly Visible' : 'Hidden Until Filled' }})</label>
              <input id="url_{{ $link->id }}" name="url" type="text" value="{{ $link->url }}" placeholder="https://... or mailto:..." class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-mono" />
            </div>
            <div class="sm:col-span-12 flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 dark:border-charcoal-800">
              <label for="act_{{ $link->id }}" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
                <input id="act_{{ $link->id }}" name="is_active" type="checkbox" value="1" @checked($link->is_active) class="w-4 h-4 accent-sky-600" />
                <span>Active</span>
              </label>
              <div class="flex items-center gap-2">
                <button type="submit" class="min-h-[44px] px-4 bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded">
                  Save
                </button>
              </div>
            </div>
          </form>
          <form method="POST" action="{{ route('admin.social.destroy', $link) }}" class="mt-2 text-right" onsubmit="return confirm('Delete {{ addslashes($link->platform) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline min-h-[36px] px-2">Remove Channel</button>
          </form>
        </div>
      @endforeach
    </section>
  </div>
@endsection
