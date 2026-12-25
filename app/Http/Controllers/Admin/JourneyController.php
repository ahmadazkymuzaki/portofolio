<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Journey;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JourneyController extends Controller
{
    public const CATEGORIES = [
        'Education',
        'Experience',
        'Business',
        'Achievement',
        'Personal Development',
    ];

    public function index()
    {
        $journeys = Journey::orderBy('display_order')->orderBy('id')->get();
        $categories = self::CATEGORIES;

        return view('admin.journeys.index', compact('journeys', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year_range' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:4000'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['display_order'] = $validated['display_order'] ?? ((int) Journey::max('display_order') + 1);
        $validated['is_featured'] = $request->boolean('is_featured');

        $journey = Journey::create($validated);

        ActivityLog::record('created', 'Journey', "Created journey entry: {$journey->year_range} / {$journey->title}", $journey);

        return redirect()->route('admin.journeys.index')
            ->with('success', 'Journey timeline entry created.');
    }

    public function edit(Journey $journey)
    {
        $categories = self::CATEGORIES;
        return view('admin.journeys.edit', compact('journey', 'categories'));
    }

    public function update(Request $request, Journey $journey)
    {
        $validated = $request->validate([
            'year_range' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:4000'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $journey->update($validated);

        ActivityLog::record('updated', 'Journey', "Updated journey entry: {$journey->title}", $journey);

        return redirect()->route('admin.journeys.index')
            ->with('success', 'Journey timeline entry updated.');
    }

    public function toggleStatus(Journey $journey)
    {
        $journey->status = $journey->status === 'published' ? 'draft' : 'published';
        $journey->save();

        ActivityLog::record('status_changed', 'Journey', "Set journey '{$journey->title}' to {$journey->status}.", $journey);

        return redirect()->route('admin.journeys.index')
            ->with('success', "Timeline entry status updated to {$journey->status}.");
    }

    public function reorder(Request $request)
    {
        $orders = $request->validate([
            'orders' => ['required', 'array'],
            'orders.*' => ['required', 'integer', 'min:0', 'max:9999'],
        ])['orders'];

        foreach ($orders as $id => $order) {
            Journey::where('id', (int) $id)->update(['display_order' => (int) $order]);
        }

        ActivityLog::record('reordered', 'Journey', 'Reordered timeline entries.');

        return redirect()->route('admin.journeys.index')
            ->with('success', 'Timeline display order saved.');
    }

    public function destroy(Journey $journey)
    {
        $title = $journey->title;
        $journey->delete();

        ActivityLog::record('deleted', 'Journey', "Removed journey entry: {$title}");

        return redirect()->route('admin.journeys.index')
            ->with('success', 'Timeline entry removed.');
    }
}
