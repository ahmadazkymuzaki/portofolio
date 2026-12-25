@extends('admin.layouts.app')

@section('title', 'Media Library')
@section('breadcrumb', 'Media Library')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Media Library</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Upload, inspect dimensions, copy asset URLs, edit alt text, and check content references before deletion. Uploaded images also feed the Beyond Technology gallery.
    </p>
  </div>

  <!-- Multi-file Upload Bar -->
  <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6">
    <h2 class="text-xs sm:text-sm font-bold uppercase font-mono tracking-wider mb-3">Upload New Media (JPG, JPEG, PNG, WEBP, Sanitized SVG)</h2>
    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
      @csrf
      <div class="sm:col-span-5 min-w-0">
        <label for="media_files" class="block text-xs font-semibold mb-1.5">Select One or Multiple Files (Max 20 MB each)</label>
        <input id="media_files" name="files[]" type="file" multiple required accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full max-w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:min-h-[38px] file:px-3 file:py-1.5 file:rounded file:border file:border-slate-300 dark:file:border-charcoal-700 file:bg-slate-50 dark:file:bg-charcoal-800 file:text-xs file:font-semibold file:text-slate-800 dark:file:text-slate-200" />
      </div>
      <div class="sm:col-span-5">
        <label for="default_alt" class="block text-xs font-semibold mb-1.5">Default Alt Text / Caption (Optional)</label>
        <input id="default_alt" name="alt_text" type="text" placeholder="Descriptive alt text for accessibility" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
      </div>
      <div class="sm:col-span-2">
        <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
          Upload Files
        </button>
      </div>
    </form>
  </section>

  <!-- Search & Type Filter -->
  <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.media.index') }}" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
      <label for="media_q" class="sr-only">Search Media</label>
      <input id="media_q" name="q" type="search" value="{{ request('q') }}" placeholder="Search title, filename, or alt..." class="min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-sm w-full sm:w-64" />
      <div class="flex items-center gap-2 w-full sm:w-auto">
        <label for="media_type" class="sr-only">Filter by Extension</label>
        <select id="media_type" name="type" class="flex-1 sm:flex-none min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-sm font-mono">
          <option value="">All Types</option>
          @foreach(['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext)
            <option value="{{ $ext }}" @selected(request('type') === $ext)>{{ strtoupper($ext) }}</option>
          @endforeach
        </select>
        <button type="submit" class="min-h-[44px] px-4 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 rounded text-xs font-semibold">
          Filter
        </button>
        @if(request('q') || request('type'))
          <a href="{{ route('admin.media.index') }}" class="min-h-[44px] px-3 inline-flex items-center text-xs font-semibold text-sky-600">Reset</a>
        @endif
      </div>
    </form>
    <div class="font-mono text-xs text-slate-500">
      Total: {{ $mediaItems->total() }} file(s)
    </div>
  </section>

  <!-- Media Inventory Grid -->
  <div x-data="{ copiedId: null }" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($mediaItems as $item)
      @php $refs = $item->usageReferences(); @endphp
      <article class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 flex flex-col justify-between">
        <div>
          <div class="h-44 bg-slate-100 dark:bg-charcoal-950 border-b border-slate-200 dark:border-charcoal-700 overflow-hidden flex items-center justify-center p-2">
            <img src="{{ $item->url }}" alt="{{ $item->alt_text ?: $item->title }}" width="400" height="260" class="max-h-full max-w-full object-contain" loading="lazy" />
          </div>
          <div class="p-4 space-y-3">
            <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-slate-500">
              <span>{{ strtoupper($item->extension) }} / {{ $item->human_size }}</span>
              <span>{{ $item->width && $item->height ? $item->width . 'x' . $item->height . 'px' : 'Vector/SVG' }}</span>
            </div>

            <form method="POST" action="{{ route('admin.media.update', $item) }}" class="space-y-2">
              @csrf
              @method('PUT')
              <div>
                <label for="m_title_{{ $item->id }}" class="block text-[11px] font-mono text-slate-500">Title / Rename</label>
                <input id="m_title_{{ $item->id }}" name="title" type="text" required value="{{ $item->title }}" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-semibold" />
              </div>
              <div>
                <label for="m_alt_{{ $item->id }}" class="block text-[11px] font-mono text-slate-500">Alt Text</label>
                <input id="m_alt_{{ $item->id }}" name="alt_text" type="text" value="{{ $item->alt_text }}" class="w-full min-h-[44px] px-2.5 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs" />
              </div>
              <button type="submit" class="w-full min-h-[44px] border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold hover:bg-slate-100 dark:hover:bg-charcoal-800">
                Save Metadata
              </button>
            </form>

            @if(!empty($refs))
              <div class="text-[11px] font-mono px-2.5 py-1.5 bg-sky-50 dark:bg-sky-950/40 text-sky-800 dark:text-sky-300 border border-sky-200 dark:border-sky-800 rounded">
                In use: {{ implode(', ', $refs) }}
              </div>
            @endif
          </div>
        </div>

        <div class="px-4 py-3 border-t border-slate-200 dark:border-charcoal-700 flex items-center justify-between gap-2">
          <button
            type="button"
            @click="navigator.clipboard.writeText('{{ $item->url }}'); copiedId = {{ $item->id }}; setTimeout(() => copiedId = null, 1800)"
            class="min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-semibold"
          >
            <span x-text="copiedId === {{ $item->id }} ? 'URL Copied' : 'Copy URL'">Copy URL</span>
          </button>

          <form method="POST" action="{{ route('admin.media.destroy', $item) }}" class="flex items-center gap-2" onsubmit="return confirm('Delete media file {{ addslashes($item->title) }}?');">
            @csrf
            @method('DELETE')
            @if(!empty($refs))
              <label for="force_{{ $item->id }}" class="inline-flex items-center gap-1 text-[11px] text-amber-600 dark:text-amber-400">
                <input id="force_{{ $item->id }}" name="force" type="checkbox" value="1" />
                <span>Force</span>
              </label>
            @endif
            <button type="submit" class="min-h-[44px] px-3 text-xs font-semibold text-rose-600 hover:underline">
              Delete
            </button>
          </form>
        </div>
      </article>
    @empty
      <div class="col-span-full border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-8 text-center text-slate-500">
        No media files uploaded yet. Upload images above to populate your library and personal gallery.
      </div>
    @endforelse
  </div>

  <div>
    {{ $mediaItems->links() }}
  </div>
@endsection
