<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SkillController extends Controller
{
    public function index()
    {
        $categories = SkillCategory::with('skills.iconMedia')
            ->orderBy('display_order')
            ->get();
        $mediaItems = Media::orderByDesc('created_at')->limit(50)->get();

        return view('admin.skills.index', compact('categories', 'mediaItems'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        $category = SkillCategory::updateOrCreate(
            ['slug' => $slug],
            [
                'name' => $validated['name'],
                'display_order' => $validated['display_order'] ?? ((int) SkillCategory::max('display_order') + 1),
                'is_visible' => $request->boolean('is_visible', true),
            ]
        );

        ActivityLog::record('created', 'Skills & Technologies', "Saved skill category: {$category->name}", $category);

        return redirect()->route('admin.skills.index')
            ->with('success', 'Technology category saved.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'skill_category_id' => ['required', 'exists:skill_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'icon_code' => ['nullable', 'string', 'max:30'],
            'media_id' => ['nullable', 'exists:media,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'proficiency_label' => ['nullable', 'string', 'max:60'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $validated['display_order'] = $validated['display_order'] ?? ((int) Skill::where('skill_category_id', $validated['skill_category_id'])->max('display_order') + 1);
        $validated['is_visible'] = $request->boolean('is_visible', true);

        $skill = Skill::create($validated);

        ActivityLog::record('created', 'Skills & Technologies', "Added technology: {$skill->name}", $skill);

        return redirect()->route('admin.skills.index')
            ->with('success', "Technology '{$skill->name}' added.");
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'skill_category_id' => ['required', 'exists:skill_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'icon_code' => ['nullable', 'string', 'max:30'],
            'media_id' => ['nullable', 'exists:media,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'proficiency_label' => ['nullable', 'string', 'max:60'],
            'display_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');
        $skill->update($validated);

        ActivityLog::record('updated', 'Skills & Technologies', "Updated technology: {$skill->name}", $skill);

        return redirect()->route('admin.skills.index')
            ->with('success', "Technology '{$skill->name}' updated.");
    }

    public function toggleVisibility(Skill $skill)
    {
        $skill->is_visible = ! $skill->is_visible;
        $skill->save();

        ActivityLog::record('visibility_toggled', 'Skills & Technologies', "Toggled visibility for {$skill->name}", $skill);

        return redirect()->route('admin.skills.index')
            ->with('success', "Visibility updated for '{$skill->name}'.");
    }

    public function destroy(Skill $skill)
    {
        $name = $skill->name;
        $skill->delete();

        ActivityLog::record('deleted', 'Skills & Technologies', "Deleted technology: {$name}");

        return redirect()->route('admin.skills.index')
            ->with('success', "Technology '{$name}' removed.");
    }
}
