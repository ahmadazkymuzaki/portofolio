<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\Profile;
use App\Services\MediaService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Profile::with('photo')->firstOrFail();
        $mediaItems = Media::orderByDesc('created_at')->limit(50)->get();

        return view('admin.profile.edit', compact('profile', 'mediaItems'));
    }

    public function update(Request $request)
    {
        $profile = Profile::firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'display_name' => ['required', 'string', 'max:160'],
            'monogram' => ['required', 'string', 'max:10'],
            'professional_title' => ['required', 'string', 'max:200'],
            'personal_headline' => ['required', 'string', 'max:200'],
            'headline_second_line' => ['required', 'string', 'max:120'],
            'headline_accent' => ['required', 'string', 'max:120'],
            'short_bio' => ['required', 'string', 'max:1000'],
            'full_bio' => ['nullable', 'string', 'max:10000'],
            'location' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:50'],
            'current_position' => ['nullable', 'string', 'max:160'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'positioning_items' => ['nullable', 'string', 'max:2000'],
            'profile_media_id' => ['nullable', 'exists:media,id'],
            'profile_photo' => ['nullable', 'file', 'max:20480'],
            'edu_school' => ['nullable', 'array'],
            'edu_school.*' => ['nullable', 'string', 'max:200'],
            'edu_program' => ['nullable', 'array'],
            'edu_program.*' => ['nullable', 'string', 'max:160'],
            'edu_period' => ['nullable', 'array'],
            'edu_period.*' => ['nullable', 'string', 'max:80'],
        ]);

        if ($request->hasFile('profile_photo')) {
            $media = MediaService::storeUploadedImage(
                $request->file('profile_photo'),
                $validated['full_name'] . ' Profile Photo',
                $validated['full_name'],
                'profile'
            );
            $validated['profile_media_id'] = $media->id;
        } elseif ($request->boolean('clear_profile_photo')) {
            $validated['profile_media_id'] = null;
        }

        $educationItems = [];
        $schools = $request->input('edu_school', []);
        $programs = $request->input('edu_program', []);
        $periods = $request->input('edu_period', []);

        foreach ($schools as $idx => $school) {
            $schoolVal = trim((string) $school);
            if ($schoolVal !== '') {
                $educationItems[] = [
                    'school' => $schoolVal,
                    'program' => trim((string) ($programs[$idx] ?? '')),
                    'period' => trim((string) ($periods[$idx] ?? '')),
                ];
            }
        }

        $validated['education_items'] = $educationItems;
        unset($validated['profile_photo'], $validated['edu_school'], $validated['edu_program'], $validated['edu_period']);

        $profile->update($validated);

        ActivityLog::record('updated', 'Profile', 'Updated personal profile information.', $profile);

        return redirect()->route('admin.profile.edit')
            ->with('success', 'Profile information saved and published to the portfolio.');
    }
}
