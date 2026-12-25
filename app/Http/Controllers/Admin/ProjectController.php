<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public const STATUSES = [
        'Planning',
        'In Development',
        'Ongoing',
        'Completed',
        'Archived',
    ];

    public const DIAGRAMS = [
        'billing' => 'ISP Billing & Gateway Schematic',
        'ecosystem' => 'Business Ecosystem Schematic',
        'saas' => 'Multi-Tenant SaaS Schematic',
        'fiber' => 'Optical Fiber ODC/ODP Map Schematic',
        'monitoring' => 'OLT & ONU Signal Telemetry Schematic',
    ];

    public function index()
    {
        $projects = Project::with('featuredMedia')
            ->orderBy('display_order')
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $project = new Project([
            'project_status' => 'In Development',
            'is_published' => false,
            'is_featured' => true,
            'display_order' => (int) Project::max('display_order') + 1,
            'diagram_type' => 'ecosystem',
        ]);
        $statuses = self::STATUSES;
        $diagrams = self::DIAGRAMS;
        $mediaItems = Media::orderByDesc('created_at')->limit(60)->get();
        $previewUrl = null;

        return view('admin.projects.form', compact('project', 'statuses', 'diagrams', 'mediaItems', 'previewUrl'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?: $validated['title']);

        if ($request->hasFile('featured_upload')) {
            $media = MediaService::storeUploadedImage(
                $request->file('featured_upload'),
                $validated['title'],
                $validated['title'],
                'projects'
            );
            $validated['featured_media_id'] = $media->id;
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');
        unset($validated['featured_upload'], $validated['gallery_uploads']);

        $project = Project::create($validated);
        $this->attachGalleryUploads($request, $project);

        ActivityLog::record('created', 'Projects', "Created project: {$project->title}", $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project saved. You can preview it or publish when ready.');
    }

    public function edit(Project $project)
    {
        $project->load(['featuredMedia', 'galleryImages.media']);
        $statuses = self::STATUSES;
        $diagrams = self::DIAGRAMS;
        $mediaItems = Media::orderByDesc('created_at')->limit(60)->get();

        $previewUrl = URL::temporarySignedRoute(
            'portfolio.project.preview',
            now()->addMinutes(60),
            ['project' => $project->slug]
        );

        return view('admin.projects.form', compact('project', 'statuses', 'diagrams', 'mediaItems', 'previewUrl'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request, $project->id);
        $validated['slug'] = $this->generateUniqueSlug($validated['slug'] ?: $validated['title'], $project->id);

        if ($request->hasFile('featured_upload')) {
            $media = MediaService::storeUploadedImage(
                $request->file('featured_upload'),
                $validated['title'],
                $validated['title'],
                'projects'
            );
            $validated['featured_media_id'] = $media->id;
        } elseif ($request->boolean('clear_featured_media')) {
            $validated['featured_media_id'] = null;
        }

        $validated['is_published'] = $request->boolean('is_published');
        $validated['is_featured'] = $request->boolean('is_featured');
        unset($validated['featured_upload'], $validated['gallery_uploads']);

        $project->update($validated);
        $this->attachGalleryUploads($request, $project);

        ActivityLog::record('updated', 'Projects', "Updated project: {$project->title}", $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project changes saved.');
    }

    public function togglePublish(Project $project)
    {
        $project->is_published = ! $project->is_published;
        $project->save();

        $state = $project->is_published ? 'published' : 'draft';
        ActivityLog::record('publish_toggled', 'Projects', "Marked project '{$project->title}' as {$state}.", $project);

        return redirect()->route('admin.projects.index')
            ->with('success', "Project '{$project->title}' is now {$state}.");
    }

    public function reorder(Request $request)
    {
        $orders = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*' => ['required', 'integer', 'min:0', 'max:9999'],
        ])['orders'];

        foreach ($orders as $id => $order) {
            Project::where('id', (int) $id)->update(['display_order' => (int) $order]);
        }

        ActivityLog::record('reordered', 'Projects', 'Updated project display ordering.');

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project display order updated.');
    }

    public function destroyGalleryImage(Project $project, ProjectImage $projectImage)
    {
        if ($projectImage->project_id === $project->id) {
            $projectImage->delete();
            ActivityLog::record('gallery_removed', 'Projects', "Removed gallery image from {$project->title}", $project);
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Gallery image detached from project.');
    }

    public function destroy(Project $project)
    {
        $title = $project->title;
        $project->delete();

        ActivityLog::record('deleted', 'Projects', "Deleted project: {$title}");

        return redirect()->route('admin.projects.index')
            ->with('success', "Project '{$title}' moved to trash.");
    }

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190'],
            'category' => ['nullable', 'string', 'max:140'],
            'short_description' => ['required', 'string', 'max:1200'],
            'full_description' => ['nullable', 'string', 'max:20000'],
            'featured_media_id' => ['nullable', 'exists:media,id'],
            'featured_upload' => ['nullable', 'file', 'max:20480'],
            'gallery_uploads' => ['nullable', 'array'],
            'gallery_uploads.*' => ['file', 'max:20480'],
            'diagram_type' => ['required', Rule::in(array_keys(self::DIAGRAMS))],
            'role' => ['nullable', 'string', 'max:160'],
            'technologies' => ['nullable', 'string', 'max:1000'],
            'key_features' => ['nullable', 'string', 'max:5000'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'project_status' => ['required', Rule::in(self::STATUSES)],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function generateUniqueSlug(string $raw, ?int $ignoreId = null): string
    {
        $base = Str::slug($raw) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (
            Project::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function attachGalleryUploads(Request $request, Project $project): void
    {
        if (! $request->hasFile('gallery_uploads')) {
            return;
        }

        $nextOrder = (int) $project->galleryImages()->max('display_order') + 1;
        foreach ($request->file('gallery_uploads') as $file) {
            $media = MediaService::storeUploadedImage(
                $file,
                $project->title . ' Gallery',
                $project->title,
                'projects/gallery'
            );
            ProjectImage::create([
                'project_id' => $project->id,
                'media_id' => $media->id,
                'caption' => $media->title,
                'display_order' => $nextOrder++,
            ]);
        }
    }
}
