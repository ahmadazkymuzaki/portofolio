@extends('admin.layouts.app')

@section('title', 'SEO Settings')
@section('breadcrumb', 'SEO Settings')

@section('content')
  <div class="flex flex-wrap items-end justify-between gap-4 border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">SEO &amp; Structured Data Settings</h1>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
        Configure dynamic titles, Open Graph metadata, Person JSON-LD schema, sitemap.xml, and robots.txt rules.
      </p>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('portfolio.sitemap') }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-semibold">
        View sitemap.xml
      </a>
      <a href="{{ route('portfolio.robots') }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-3.5 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-mono font-semibold">
        View robots.txt
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
    <!-- Global / Home SEO -->
    <form method="POST" action="{{ route('admin.seo.update', 'global') }}" enctype="multipart/form-data" class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-4">
      @csrf
      @method('PUT')
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
        Global &amp; Homepage SEO
      </h2>

      <div>
        <label for="g_site_title" class="block text-xs font-semibold mb-1">Website Title</label>
        <input id="g_site_title" name="site_title" type="text" required value="{{ old('site_title', $globalSeo->site_title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
      </div>
      <div>
        <label for="g_meta_desc" class="block text-xs font-semibold mb-1">Meta Description</label>
        <textarea id="g_meta_desc" name="meta_description" rows="3" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('meta_description', $globalSeo->meta_description) }}</textarea>
      </div>
      <div>
        <label for="g_keywords" class="block text-xs font-semibold mb-1">Keywords</label>
        <input id="g_keywords" name="keywords" type="text" value="{{ old('keywords', $globalSeo->keywords) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
      </div>
      <div>
        <label for="g_canonical" class="block text-xs font-semibold mb-1">Canonical URL (Optional)</label>
        <input id="g_canonical" name="canonical_url" type="url" value="{{ old('canonical_url', $globalSeo->canonical_url) }}" placeholder="https://..." class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label for="g_og_title" class="block text-xs font-semibold mb-1">Open Graph Title</label>
          <input id="g_og_title" name="og_title" type="text" value="{{ old('og_title', $globalSeo->og_title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="g_twitter" class="block text-xs font-semibold mb-1">Twitter Card Type</label>
          <select id="g_twitter" name="twitter_card" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="summary_large_image" @selected($globalSeo->twitter_card === 'summary_large_image')>summary_large_image</option>
            <option value="summary" @selected($globalSeo->twitter_card === 'summary')>summary</option>
          </select>
        </div>
      </div>
      <div>
        <label for="g_og_desc" class="block text-xs font-semibold mb-1">Open Graph Description</label>
        <textarea id="g_og_desc" name="og_description" rows="2" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('og_description', $globalSeo->og_description) }}</textarea>
      </div>
      <div>
        <label for="g_og_upload" class="block text-xs font-semibold mb-1">Upload Open Graph Share Image</label>
        <input id="g_og_upload" name="og_upload" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs" />
      </div>
      <div>
        <label for="g_robots" class="block text-xs font-semibold mb-1">Robots Meta Directive</label>
        <input id="g_robots" name="robots_meta" type="text" required value="{{ old('robots_meta', $globalSeo->robots_meta) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <div>
        <label for="g_robots_txt" class="block text-xs font-semibold mb-1">Custom robots.txt Override (Leave blank for automatic)</label>
        <textarea id="g_robots_txt" name="custom_robots_txt" rows="3" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-xs font-mono">{{ old('custom_robots_txt', $globalSeo->custom_robots_txt) }}</textarea>
      </div>
      <label for="g_schema" class="inline-flex items-center gap-2 text-xs font-semibold min-h-[44px]">
        <input id="g_schema" name="enable_person_schema" type="checkbox" value="1" @checked($globalSeo->enable_person_schema) class="w-4 h-4 accent-sky-600" />
        <span>Output JSON-LD Person Structured Data</span>
      </label>

      <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
        Save Global SEO
      </button>
    </form>

    <!-- Project Pages Default SEO -->
    <form method="POST" action="{{ route('admin.seo.update', 'projects') }}" class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-4">
      @csrf
      @method('PUT')
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
        Project Detail Pages Fallback SEO
      </h2>

      <div>
        <label for="p_site_title" class="block text-xs font-semibold mb-1">Fallback Title Suffix</label>
        <input id="p_site_title" name="site_title" type="text" required value="{{ $projectsSeo->site_title }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
      </div>
      <div>
        <label for="p_meta_desc" class="block text-xs font-semibold mb-1">Fallback Meta Description</label>
        <textarea id="p_meta_desc" name="meta_description" rows="3" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ $projectsSeo->meta_description }}</textarea>
      </div>
      <div>
        <label for="p_twitter" class="block text-xs font-semibold mb-1">Twitter Card</label>
        <select id="p_twitter" name="twitter_card" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
          <option value="summary_large_image" @selected($projectsSeo->twitter_card === 'summary_large_image')>summary_large_image</option>
          <option value="summary" @selected($projectsSeo->twitter_card === 'summary')>summary</option>
        </select>
      </div>
      <div>
        <label for="p_robots" class="block text-xs font-semibold mb-1">Robots Meta</label>
        <input id="p_robots" name="robots_meta" type="text" required value="{{ $projectsSeo->robots_meta }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>
      <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 border border-slate-300 dark:border-charcoal-700 text-sm font-semibold rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
        Save Project SEO Defaults
      </button>
    </form>
  </div>
@endsection
