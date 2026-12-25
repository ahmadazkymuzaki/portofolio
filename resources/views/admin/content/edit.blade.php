@extends('admin.layouts.app')

@section('title', 'Edit Content Section')
@section('breadcrumb', 'Content Pages / ' . $section->section_key)

@section('content')
  <div class="flex items-center justify-between border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Edit Section: {{ $section->heading }}</h1>
      <p class="text-xs font-mono text-slate-500 mt-1">KEY: {{ $section->section_key }} (HTML is automatically sanitized on save)</p>
    </div>
    <a href="{{ route('admin.content.index') }}" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold">
      Back to Sections
    </a>
  </div>

  <form
    method="POST"
    action="{{ route('admin.content.update', $section) }}"
    x-data="{
      insertTag(open, close) {
        const ta = this.$refs.richArea;
        const start = ta.selectionStart;
        const end = ta.selectionEnd;
        const sel = ta.value.substring(start, end) || 'text';
        ta.value = ta.value.substring(0, start) + open + sel + close + ta.value.substring(end);
        ta.focus();
      }
    }"
    class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-5 max-w-4xl"
  >
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label for="section_label" class="block text-xs font-semibold mb-1">Section Index Label</label>
        <input id="section_label" name="section_label" type="text" required value="{{ old('section_label', $section->section_label) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <div>
        <label for="display_order" class="block text-xs font-semibold mb-1">Display Order</label>
        <input id="display_order" name="display_order" type="number" min="0" required value="{{ old('display_order', $section->display_order) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <div class="flex items-end">
        <label for="is_visible" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
          <input id="is_visible" name="is_visible" type="checkbox" value="1" @checked(old('is_visible', $section->is_visible)) class="w-4 h-4 accent-sky-600" />
          <span>Display section on public website</span>
        </label>
      </div>
    </div>

    <div>
      <label for="heading" class="block text-xs font-semibold mb-1">Section Heading</label>
      <input id="heading" name="heading" type="text" required value="{{ old('heading', $section->heading) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
    </div>

    <div>
      <label for="subtitle" class="block text-xs font-semibold mb-1">Subtitle / Lead Line</label>
      <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $section->subtitle) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
    </div>

    <!-- Safe Rich Text Editor -->
    <div>
      <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
        <label for="description" class="text-xs font-semibold">Rich Text Body (Sanitized HTML)</label>
        <div class="flex flex-wrap gap-1">
          <button type="button" @click="insertTag('<p>', '</p>')" class="min-h-[36px] px-2.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono">P</button>
          <button type="button" @click="insertTag('<strong>', '</strong>')" class="min-h-[36px] px-2.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-bold">B</button>
          <button type="button" @click="insertTag('<em>', '</em>')" class="min-h-[36px] px-2.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono italic">I</button>
          <button type="button" @click="insertTag('<ul>\n  <li>', '</li>\n</ul>')" class="min-h-[36px] px-2.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono">List</button>
          <button type="button" @click="insertTag('<blockquote>', '</blockquote>')" class="min-h-[36px] px-2.5 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono">Quote</button>
        </div>
      </div>
      <textarea
        id="description"
        name="description"
        x-ref="richArea"
        rows="7"
        class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono"
      >{{ old('description', $section->description) }}</textarea>
    </div>

    @if(is_array($section->structured_items) && count($section->structured_items) > 0)
      <div class="pt-4 border-t border-slate-200 dark:border-charcoal-700 space-y-4">
        <h2 class="text-xs font-bold uppercase font-mono">Structured Section Items</h2>
        @foreach($section->structured_items as $idx => $item)
          <div class="p-4 border border-slate-200 dark:border-charcoal-700 space-y-3">
            <div>
              <label for="item_title_{{ $idx }}" class="block text-xs font-semibold mb-1">Item {{ $idx + 1 }} Title</label>
              <input id="item_title_{{ $idx }}" name="item_title[]" type="text" value="{{ $item['title'] ?? '' }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
            </div>
            <div>
              <label for="item_detail_{{ $idx }}" class="block text-xs font-semibold mb-1">Summary / Detail</label>
              <input id="item_detail_{{ $idx }}" name="item_detail[]" type="text" value="{{ $item['summary'] ?? ($item['detail'] ?? '') }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
            </div>
            @if($section->section_key === 'what_i_do')
              <div>
                <label for="item_sublist_{{ $idx }}" class="block text-xs font-semibold mb-1">Capabilities (One per line)</label>
                <textarea id="item_sublist_{{ $idx }}" name="item_sublist[]" rows="4" class="w-full p-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-mono">{{ isset($item['items']) ? implode("\n", $item['items']) : '' }}</textarea>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    @endif

    <button type="submit" class="min-h-[44px] px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
      Save Section Content
    </button>
  </form>
@endsection
