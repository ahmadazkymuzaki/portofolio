<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContentSection;
use App\Services\HtmlSanitizer;
use Illuminate\Http\Request;

class ContentSectionController extends Controller
{
    public function index()
    {
        $sections = ContentSection::orderBy('display_order')->get();
        return view('admin.content.index', compact('sections'));
    }

    public function edit(ContentSection $contentSection)
    {
        return view('admin.content.edit', ['section' => $contentSection]);
    }

    public function update(Request $request, ContentSection $contentSection)
    {
        $validated = $request->validate([
            'section_label' => ['required', 'string', 'max:80'],
            'heading' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:15000'],
            'display_order' => ['required', 'integer', 'min:0', 'max:99'],
            'is_visible' => ['nullable', 'boolean'],
            'item_title' => ['nullable', 'array'],
            'item_title.*' => ['nullable', 'string', 'max:160'],
            'item_detail' => ['nullable', 'array'],
            'item_detail.*' => ['nullable', 'string', 'max:1000'],
            'item_sublist' => ['nullable', 'array'],
            'item_sublist.*' => ['nullable', 'string', 'max:1500'],
        ]);

        $cleanHtml = HtmlSanitizer::cleanRichHtml($validated['description'] ?? '');

        $structured = $contentSection->structured_items;
        if ($request->has('item_title')) {
            $structured = [];
            $titles = $request->input('item_title', []);
            $details = $request->input('item_detail', []);
            $sublists = $request->input('item_sublist', []);

            foreach ($titles as $idx => $t) {
                $tVal = trim((string) $t);
                if ($tVal === '') {
                    continue;
                }
                $entry = [
                    'index' => str_pad((string) (count($structured) + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $tVal,
                ];
                $dVal = trim((string) ($details[$idx] ?? ''));
                if ($contentSection->section_key === 'what_i_do') {
                    $entry['summary'] = $dVal;
                    $rawLines = (string) ($sublists[$idx] ?? '');
                    $entry['items'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawLines))));
                } else {
                    $entry['detail'] = $dVal;
                }
                $structured[] = $entry;
            }
        }

        $contentSection->update([
            'section_label' => $validated['section_label'],
            'heading' => $validated['heading'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $cleanHtml,
            'structured_items' => $structured,
            'display_order' => $validated['display_order'],
            'is_visible' => $request->boolean('is_visible'),
        ]);

        ActivityLog::record('updated', 'Content Pages', "Updated content section: {$contentSection->section_key}", $contentSection);

        return redirect()->route('admin.content.index')
            ->with('success', "Content section '{$contentSection->heading}' updated.");
    }
}
