<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class AppearanceController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::with(['logoMedia', 'faviconMedia'])->firstOrCreate(['id' => 1]);
        $profile = Profile::with('photo')->firstOrFail();
        $mediaItems = Media::orderByDesc('created_at')->limit(50)->get();

        $previewUrl = URL::temporarySignedRoute('portfolio.preview', now()->addMinutes(60));

        return view('admin.appearance.edit', compact('settings', 'profile', 'mediaItems', 'previewUrl'));
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::firstOrCreate(['id' => 1]);
        $profile = Profile::firstOrFail();

        $validated = $request->validate([
            'primary_accent' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_preset' => ['required', Rule::in(['electric-blue', 'burnt-orange', 'custom'])],
            'background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'typography' => ['required', Rule::in(['Manrope', 'Inter', 'Plus Jakarta Sans'])],
            'default_theme' => ['required', Rule::in(['dark', 'light'])],
            'website_status' => ['required', Rule::in(['online', 'maintenance'])],
            'logo_media_id' => ['nullable', 'exists:media,id'],
            'favicon_media_id' => ['nullable', 'exists:media,id'],
            'logo_upload' => ['nullable', 'file', 'max:20480'],
            'favicon_upload' => ['nullable', 'file', 'max:20480'],
            'profile_upload' => ['nullable', 'file', 'max:20480'],
            'footer_title' => ['nullable', 'string', 'max:160'],
            'footer_tagline' => ['nullable', 'string', 'max:220'],
        ]);

        if ($request->hasFile('logo_upload')) {
            $logo = MediaService::storeUploadedImage($request->file('logo_upload'), 'Site Logo', 'Ahmad Azky Muzaki Logo', 'branding');
            $validated['logo_media_id'] = $logo->id;
        }
        if ($request->hasFile('favicon_upload')) {
            $fav = MediaService::storeUploadedImage($request->file('favicon_upload'), 'Site Favicon', 'Favicon', 'branding');
            $validated['favicon_media_id'] = $fav->id;
        }
        if ($request->hasFile('profile_upload')) {
            $profImg = MediaService::storeUploadedImage($request->file('profile_upload'), 'Profile Portrait', $profile->full_name, 'profile');
            $profile->update(['profile_media_id' => $profImg->id]);
        }

        if ($validated['accent_preset'] === 'electric-blue') {
            $validated['primary_accent'] = '#38BDF8';
        } elseif ($validated['accent_preset'] === 'burnt-orange') {
            $validated['primary_accent'] = '#F97316';
        }

        foreach (['about', 'journey', 'domains', 'projects', 'stack', 'beyond', 'philosophy', 'contact'] as $navKey) {
            $validated['show_nav_' . $navKey] = $request->boolean('show_nav_' . $navKey);
        }

        unset($validated['logo_upload'], $validated['favicon_upload'], $validated['profile_upload']);

        $settings->update($validated);

        ActivityLog::record('updated', 'Appearance', 'Updated site appearance and theme settings.', $settings);

        return redirect()->route('admin.appearance.edit')
            ->with('success', 'Appearance settings updated.');
    }
}
