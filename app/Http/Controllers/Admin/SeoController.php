<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\SeoSetting;
use App\Services\MediaService;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $globalSeo = SeoSetting::with('ogMedia')->firstOrCreate(
            ['page_key' => 'global'],
            ['site_title' => 'Ahmad Azky Muzaki | Personal Portfolio']
        );
        $projectsSeo = SeoSetting::with('ogMedia')->firstOrCreate(
            ['page_key' => 'projects'],
            ['site_title' => 'Projects | Ahmad Azky Muzaki']
        );
        $mediaItems = Media::orderByDesc('created_at')->limit(50)->get();

        return view('admin.seo.index', compact('globalSeo', 'projectsSeo', 'mediaItems'));
    }

    public function update(Request $request, string $pageKey)
    {
        $seo = SeoSetting::where('page_key', $pageKey)->firstOrFail();

        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:180'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_media_id' => ['nullable', 'exists:media,id'],
            'og_upload' => ['nullable', 'file', 'max:20480'],
            'twitter_card' => ['required', 'in:summary,summary_large_image'],
            'robots_meta' => ['required', 'string', 'max:80'],
            'custom_robots_txt' => ['nullable', 'string', 'max:2000'],
            'enable_person_schema' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('og_upload')) {
            $media = MediaService::storeUploadedImage(
                $request->file('og_upload'),
                'Open Graph Image (' . $pageKey . ')',
                $validated['site_title'],
                'seo'
            );
            $validated['og_media_id'] = $media->id;
        }

        $validated['enable_person_schema'] = $request->boolean('enable_person_schema');
        unset($validated['og_upload']);

        $seo->update($validated);

        ActivityLog::record('updated', 'SEO Settings', "Updated SEO configuration for '{$pageKey}'.", $seo);

        return redirect()->route('admin.seo.index')
            ->with('success', "SEO configuration for '{$pageKey}' updated.");
    }
}
