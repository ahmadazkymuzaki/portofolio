@extends('admin.layouts.app')

@section('title', 'Content Pages')
@section('breadcrumb', 'Content Pages')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Content Page Sections</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Edit section headings, subtitles, sanitized rich HTML copy, visibility, and ordering while keeping the frontend Swiss layout intact.
    </p>
  </div>

  <section class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-slate-50 dark:bg-charcoal-800 border-b border-slate-200 dark:border-charcoal-700 font-mono text-xs text-slate-500">
        <tr>
          <th class="px-5 py-3">Order</th>
          <th class="px-5 py-3">Section Key &amp; Label</th>
          <th class="px-5 py-3">Heading</th>
          <th class="px-5 py-3">Visibility</th>
          <th class="px-5 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200 dark:divide-charcoal-700">
        @foreach($sections as $sec)
          <tr>
            <td class="px-5 py-3.5 font-mono text-xs">{{ $sec->display_order }}</td>
            <td class="px-5 py-3.5">
              <div class="font-mono text-xs text-sky-600 dark:text-sky-400">{{ $sec->section_label }}</div>
              <div class="font-mono text-xs text-slate-500">{{ $sec->section_key }}</div>
            </td>
            <td class="px-5 py-3.5 font-semibold">{{ $sec->heading }}</td>
            <td class="px-5 py-3.5">
              <span class="inline-block px-2 py-0.5 text-xs font-mono rounded {{ $sec->is_visible ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-700 dark:bg-charcoal-800 dark:text-slate-400' }}">
                {{ $sec->is_visible ? 'Visible' : 'Hidden' }}
              </span>
            </td>
            <td class="px-5 py-3.5 text-right">
              <a href="{{ route('admin.content.edit', $sec) }}" class="min-h-[44px] px-3 inline-flex items-center text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline">
                Edit Section
              </a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </section>
@endsection
