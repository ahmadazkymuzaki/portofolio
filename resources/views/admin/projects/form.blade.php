@extends('admin.layouts.app')

@section('title', $project->exists ? 'Edit Project' : 'New Project')
@section('breadcrumb', $project->exists ? 'Projects / Edit' : 'Projects / Create')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">{{ $project->exists ? 'Edit Project: ' . $project->title : 'Create New Project' }}</h1>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
        Configure project details, technology stack tags, gallery visuals, publication status, and SEO metadata.
      </p>
    </div>
    <div class="flex items-center gap-2">
      @if($previewUrl)
        <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] px-4 inline-flex items-center bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold rounded">
          Preview Project (Signed Token)
        </a>
      @endif
      <a href="{{ route('admin.projects.index') }}" class="min-h-[44px] px-4 inline-flex items-center border border-slate-300 dark:border-charcoal-700 rounded text-xs font-semibold">
        Back to Projects
      </a>
    </div>
  </div>

  <form
    method="POST"
    action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
    enctype="multipart/form-data"
    class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
  >
    @csrf
    @if($project->exists)
      @method('PUT')
    @endif

    <div class="lg:col-span-8 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-5">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="title" class="block text-xs font-semibold mb-1.5">Project Title</label>
          <input id="title" name="title" type="text" required value="{{ old('title', $project->title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="slug" class="block text-xs font-semibold mb-1.5">URL Slug (Auto-generated if left blank)</label>
          <input id="slug" name="slug" type="text" value="{{ old('slug', $project->slug) }}" placeholder="mediatech-billing" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="category" class="block text-xs font-semibold mb-1.5">Category / Domain</label>
          <input id="category" name="category" type="text" value="{{ old('category', $project->category) }}" placeholder="ISP Billing & Network Platform" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="role" class="block text-xs font-semibold mb-1.5">My Role</label>
          <input id="role" name="role" type="text" value="{{ old('role', $project->role) }}" placeholder="Founder & Lead System Developer" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
      </div>

      <div>
        <label for="short_description" class="block text-xs font-semibold mb-1.5">Short Overview</label>
        <textarea id="short_description" name="short_description" rows="3" required class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('short_description', $project->short_description) }}</textarea>
      </div>

      <div>
        <label for="full_description" class="block text-xs font-semibold mb-1.5">Full Case Study Description</label>
        <textarea id="full_description" name="full_description" rows="6" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('full_description', $project->full_description) }}</textarea>
      </div>

      <div>
        <label for="technologies" class="block text-xs font-semibold mb-1.5">Technologies (Comma-separated tags)</label>
        <input id="technologies" name="technologies" type="text" value="{{ old('technologies', $project->technologies) }}" placeholder="Laravel, TypeScript, Next.js, PostgreSQL, MikroTik" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
      </div>

      <div>
        <label for="key_features" class="block text-xs font-semibold mb-1.5">Key Features (One feature per line)</label>
        <textarea id="key_features" name="key_features" rows="6" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('key_features', $project->key_features) }}</textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="project_url" class="block text-xs font-semibold mb-1.5">External Project URL (Leave blank if private)</label>
          <input id="project_url" name="project_url" type="url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://..." class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="github_url" class="block text-xs font-semibold mb-1.5">GitHub Repository URL (Optional)</label>
          <input id="github_url" name="github_url" type="url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/..." class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
      </div>

      <!-- SEO Fields -->
      <div class="pt-4 border-t border-slate-200 dark:border-charcoal-700 space-y-4">
        <h2 class="text-xs font-bold uppercase font-mono">Project SEO Metadata</h2>
        <div>
          <label for="seo_title" class="block text-xs font-semibold mb-1">SEO Title</label>
          <input id="seo_title" name="seo_title" type="text" value="{{ old('seo_title', $project->seo_title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="seo_description" class="block text-xs font-semibold mb-1">SEO Meta Description</label>
          <textarea id="seo_description" name="seo_description" rows="2" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('seo_description', $project->seo_description) }}</textarea>
        </div>
      </div>
    </div>

    <!-- Right Column: Publishing, Status & Media -->
    <div class="lg:col-span-4 space-y-6">
      <div class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-4">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
          Publishing &amp; Status
        </h2>
        <div>
          <label for="project_status" class="block text-xs font-semibold mb-1">Project Lifecycle Status</label>
          <select id="project_status" name="project_status" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            @foreach($statuses as $st)
              <option value="{{ $st }}" @selected(old('project_status', $project->project_status) === $st)>{{ $st }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="display_order" class="block text-xs font-semibold mb-1">Display Order</label>
          <input id="display_order" name="display_order" type="number" min="0" required value="{{ old('display_order', $project->display_order) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>

        <div class="space-y-2 pt-1">
          <label for="is_published" class="flex items-center gap-2 text-xs font-semibold min-h-[44px]">
            <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $project->is_published)) class="w-4 h-4 accent-sky-600" />
            <span>Publish on public portfolio</span>
          </label>
          <label for="is_featured" class="flex items-center gap-2 text-xs font-semibold min-h-[44px]">
            <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $project->is_featured)) class="w-4 h-4 accent-sky-600" />
            <span>Highlight in Featured Projects</span>
          </label>
        </div>

        <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm rounded">
          {{ $project->exists ? 'Save Project Changes' : 'Create Project' }}
        </button>
      </div>

      <!-- Featured Image & Schematic Fallback -->
      <div class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-4">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
          Featured Visual &amp; Gallery
        </h2>

        @if($project->featuredMedia)
          <div class="border border-slate-200 dark:border-charcoal-700 p-2">
            <img src="{{ $project->featuredMedia->url }}" alt="{{ $project->title }}" width="400" height="250" class="w-full h-40 object-cover" />
          </div>
          <label for="clear_featured_media" class="inline-flex items-center gap-2 text-xs text-rose-600 min-h-[44px]">
            <input id="clear_featured_media" name="clear_featured_media" type="checkbox" value="1" />
            <span>Remove featured image (use schematic)</span>
          </label>
        @endif

        <div>
          <label for="featured_upload" class="block text-xs font-semibold mb-1">Upload Featured Image</label>
          <input id="featured_upload" name="featured_upload" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" class="w-full text-xs" />
        </div>

        <div>
          <label for="featured_media_id" class="block text-xs font-semibold mb-1">Or Select from Media Library</label>
          <select id="featured_media_id" name="featured_media_id" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="">-- Architectural Schematic Fallback --</option>
            @foreach($mediaItems as $m)
              <option value="{{ $m->id }}" @selected(old('featured_media_id', $project->featured_media_id) == $m->id)>
                {{ $m->title }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="diagram_type" class="block text-xs font-semibold mb-1">Fallback System Schematic Style</label>
          <select id="diagram_type" name="diagram_type" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            @foreach($diagrams as $dKey => $dLabel)
              <option value="{{ $dKey }}" @selected(old('diagram_type', $project->diagram_type) === $dKey)>{{ $dLabel }}</option>
            @endforeach
          </select>
        </div>

        <div class="pt-3 border-t border-slate-200 dark:border-charcoal-700">
          <label for="gallery_uploads" class="block text-xs font-semibold mb-1">Upload Additional Gallery Images (Multiple)</label>
          <input id="gallery_uploads" name="gallery_uploads[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs" />
        </div>
      </div>
    </div>
  </form>

  @if($project->exists && $project->galleryImages->isNotEmpty())
    <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6">
      <h2 class="text-sm font-bold uppercase font-mono tracking-wider mb-4">Attached Project Gallery ({{ $project->galleryImages->count() }})</h2>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach($project->galleryImages as $gImg)
          @if($gImg->media)
            <div class="border border-slate-200 dark:border-charcoal-700 p-2 space-y-2">
              <img src="{{ $gImg->media->url }}" alt="{{ $gImg->caption }}" width="320" height="200" class="w-full h-28 object-cover" />
              <form method="POST" action="{{ route('admin.projects.gallery.destroy', [$project, $gImg]) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full min-h-[44px] text-xs font-semibold text-rose-600 border border-slate-200 dark:border-charcoal-700 rounded">
                  Remove from Project
                </button>
              </form>
            </div>
          @endif
        @endforeach
      </div>
    </section>
  @endif
@endsection
