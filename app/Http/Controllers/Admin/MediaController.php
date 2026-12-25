<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query()->orderByDesc('created_at');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($type = trim((string) $request->input('type'))) {
            $query->where('extension', strtolower($type));
        }

        $mediaItems = $query->paginate(24)->withQueryString();

        return view('admin.media.index', compact('mediaItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'max:20480'],
            'alt_text' => ['nullable', 'string', 'max:180'],
        ], [
            'files.*.max' => 'Each uploaded file must not exceed 20 MB (20,480 KB).',
        ]);

        $count = 0;
        foreach ($request->file('files') as $file) {
            MediaService::storeUploadedImage(
                $file,
                null,
                $request->input('alt_text'),
                'library'
            );
            $count++;
        }

        return redirect()->route('admin.media.index')
            ->with('success', "Uploaded {$count} media file(s) to the library.");
    }

    public function update(Request $request, Media $medium)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'alt_text' => ['nullable', 'string', 'max:180'],
        ]);

        $medium->update($validated);

        ActivityLog::record('renamed', 'Media Library', "Updated media metadata: {$medium->title}", $medium);

        return redirect()->route('admin.media.index')
            ->with('success', 'Media title and alt text updated.');
    }

    public function destroy(Request $request, Media $medium)
    {
        $references = $medium->usageReferences();

        if (! empty($references) && ! $request->boolean('force')) {
            return redirect()->route('admin.media.index')
                ->withErrors([
                    'media_in_use' => "Cannot delete '{$medium->title}' without confirmation because it is referenced by: " . implode(', ', $references) . '. Check force-delete if you want to detach and remove it.',
                ]);
        }

        $title = $medium->title;
        $medium->deleteFileFromDisk();
        $medium->delete();

        ActivityLog::record('deleted', 'Media Library', "Deleted media file: {$title}");

        return redirect()->route('admin.media.index')
            ->with('success', "Media '{$title}' deleted.");
    }
}
