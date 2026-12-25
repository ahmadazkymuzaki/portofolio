<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index()
    {
        $links = SocialLink::orderBy('display_order')->orderBy('id')->get();
        return view('admin.social.index', compact('links'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:100'],
            'display_value' => ['nullable', 'string', 'max:180'],
            'url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['url']) && ! preg_match('/^(https?:\/\/|mailto:|tel:)/i', $validated['url'])) {
            return back()->withErrors(['url' => 'URL must start with https://, http://, mailto:, or tel:.'])->withInput();
        }

        $validated['display_order'] = $validated['display_order'] ?? ((int) SocialLink::max('display_order') + 1);
        $validated['is_active'] = $request->boolean('is_active', true);

        $link = SocialLink::create($validated);

        ActivityLog::record('created', 'Social Media', "Added social channel: {$link->platform}", $link);

        return redirect()->route('admin.social.index')
            ->with('success', "Channel '{$link->platform}' added.");
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:60'],
            'label' => ['required', 'string', 'max:100'],
            'display_value' => ['nullable', 'string', 'max:180'],
            'url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['url']) && ! preg_match('/^(https?:\/\/|mailto:|tel:)/i', $validated['url'])) {
            return back()->withErrors(['url' => 'URL must start with https://, http://, mailto:, or tel:.'])->withInput();
        }

        $validated['is_active'] = $request->boolean('is_active');
        $socialLink->update($validated);

        ActivityLog::record('updated', 'Social Media', "Updated social channel: {$socialLink->platform}", $socialLink);

        return redirect()->route('admin.social.index')
            ->with('success', "Channel '{$socialLink->platform}' saved.");
    }

    public function destroy(SocialLink $socialLink)
    {
        $name = $socialLink->platform;
        $socialLink->delete();

        ActivityLog::record('deleted', 'Social Media', "Removed social channel: {$name}");

        return redirect()->route('admin.social.index')
            ->with('success', "Channel '{$name}' deleted.");
    }
}
