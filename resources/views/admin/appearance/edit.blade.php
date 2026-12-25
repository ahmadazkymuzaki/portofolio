@extends('admin.layouts.app')

@section('title', 'Appearance Management')
@section('breadcrumb', 'Appearance')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Appearance &amp; Design Configuration</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Structured visual configuration for brand assets, accent palette, typography, navigation visibility, and live preview before saving.
    </p>
  </div>

  <div
    x-data="{
      preset: '{{ old('accent_preset', $settings->accent_preset) }}',
      accent: '{{ old('primary_accent', $settings->primary_accent) }}',
      bg: '{{ old('background_color', $settings->background_color) }}',
      font: '{{ old('typography', $settings->typography) }}',
      theme: '{{ old('default_theme', $settings->default_theme) }}',
      footerTitle: '{{ addslashes(old('footer_title', $settings->footer_title ?: $profile->full_name)) }}',
      onPresetChange() {
        if (this.preset === 'electric-blue') this.accent = '#38BDF8';
        if (this.preset === 'burnt-orange') this.accent = '#F97316';
      }
    }"
    class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
  >
    <form method="POST" action="{{ route('admin.appearance.update') }}" enctype="multipart/form-data" class="lg:col-span-7 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-5">
      @csrf
      @method('PUT')

      <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
        Palette, Typography &amp; Status
      </h2>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="accent_preset" class="block text-xs font-semibold mb-1">Accent Preset</label>
          <select id="accent_preset" name="accent_preset" x-model="preset" @change="onPresetChange()" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="electric-blue">Electric Blue (#38BDF8)</option>
            <option value="burnt-orange">Burnt Orange (#F97316)</option>
            <option value="custom">Custom Hex</option>
          </select>
        </div>
        <div>
          <label for="primary_accent" class="block text-xs font-semibold mb-1">Primary Accent Hex</label>
          <input id="primary_accent" name="primary_accent" type="text" x-model="accent" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
        <div>
          <label for="background_color" class="block text-xs font-semibold mb-1">Dark Canvas Hex</label>
          <input id="background_color" name="background_color" type="text" x-model="bg" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="typography" class="block text-xs font-semibold mb-1">Primary Typography</label>
          <select id="typography" name="typography" x-model="font" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="Manrope">Manrope</option>
            <option value="Inter">Inter</option>
            <option value="Plus Jakarta Sans">Plus Jakarta Sans</option>
          </select>
        </div>
        <div>
          <label for="default_theme" class="block text-xs font-semibold mb-1">Default Theme</label>
          <select id="default_theme" name="default_theme" x-model="theme" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="dark">Dark Editorial (Recommended)</option>
            <option value="light">Light Swiss Paper</option>
          </select>
        </div>
        <div>
          <label for="website_status" class="block text-xs font-semibold mb-1">Website Status</label>
          <select id="website_status" name="website_status" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
            <option value="online" @selected($settings->website_status === 'online')>Online (Public)</option>
            <option value="maintenance" @selected($settings->website_status === 'maintenance')>Maintenance Mode</option>
          </select>
        </div>
      </div>

      <!-- Brand Uploads -->
      <div class="pt-3 border-t border-slate-200 dark:border-charcoal-700 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="logo_upload" class="block text-xs font-semibold mb-1">Upload Logo (Optional)</label>
          <input id="logo_upload" name="logo_upload" type="file" accept=".png,.webp,.svg,.jpg" class="w-full text-xs" />
        </div>
        <div>
          <label for="favicon_upload" class="block text-xs font-semibold mb-1">Upload Favicon</label>
          <input id="favicon_upload" name="favicon_upload" type="file" accept=".svg,.png,.webp" class="w-full text-xs" />
        </div>
        <div>
          <label for="profile_upload" class="block text-xs font-semibold mb-1">Upload Profile Photo</label>
          <input id="profile_upload" name="profile_upload" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs" />
        </div>
      </div>

      <!-- Section Background Photos -->
      <div class="pt-3 border-t border-slate-200 dark:border-charcoal-700 space-y-4">
        <div>
          <h3 class="text-xs font-bold uppercase font-mono mb-1">Section Background Photos</h3>
          <p class="text-xs text-slate-600 dark:text-slate-400">
            Landscape photos work best, with a calm area such as sky or mist on the left. Maximum 20 MB per photo. Save large photos one at a time.
          </p>
        </div>
        @foreach(\App\Models\SiteSetting::PHOTO_SECTIONS as $section => $label)
          @php
            $photo = $settings->sectionPhoto($section);
            $dim = old("{$section}_bg_dim", $settings->{"{$section}_bg_dim"} ?? \App\Models\SiteSetting::PHOTO_DIM_DEFAULT);
            $position = old("{$section}_bg_position", $settings->{"{$section}_bg_position"} ?: 'center');
            $selectedId = (string) old("{$section}_bg_media_id", $settings->{"{$section}_bg_media_id"});
          @endphp
          <fieldset class="border border-slate-200 dark:border-charcoal-700 p-4 space-y-4" x-data="{ dim: {{ (int) $dim }} }">
            <legend class="text-xs font-bold px-2">{{ $label }}</legend>
            @if($photo)
              <img src="{{ $photo['media']->large_url }}" alt="Current {{ $label }} background" class="w-full h-40 object-cover" loading="lazy" />
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="{{ $section }}_bg_upload" class="block text-xs font-semibold mb-1">Upload New Photo</label>
                <input id="{{ $section }}_bg_upload" name="{{ $section }}_bg_upload" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs" />
              </div>
              <div>
                <label for="{{ $section }}_bg_media_id" class="block text-xs font-semibold mb-1">Or Choose Uploaded Photo</label>
                <select id="{{ $section }}_bg_media_id" name="{{ $section }}_bg_media_id" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
                  <option value="">No photo</option>
                  @foreach($mediaItems as $item)
                    <option value="{{ $item->id }}" @selected($selectedId === (string) $item->id)>{{ $item->title }} ({{ $item->original_name }})</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label for="{{ $section }}_bg_dim" class="block text-xs font-semibold mb-1">Photo Fade: <span x-text="dim + '%'">{{ $dim }}%</span></label>
                <input id="{{ $section }}_bg_dim" name="{{ $section }}_bg_dim" type="range" min="20" max="80" step="5" value="{{ $dim }}" x-model="dim" class="w-full min-h-[44px] accent-sky-600" />
              </div>
              <div>
                <label for="{{ $section }}_bg_position" class="block text-xs font-semibold mb-1">Keep Visible When Cropped</label>
                <select id="{{ $section }}_bg_position" name="{{ $section }}_bg_position" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
                  @foreach(['top' => 'Top of photo', 'center' => 'Middle of photo', 'bottom' => 'Bottom of photo'] as $value => $text)
                    <option value="{{ $value }}" @selected($position === $value)>{{ $text }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </fieldset>
        @endforeach
      </div>

      <!-- Navigation Visibility -->
      <div class="pt-3 border-t border-slate-200 dark:border-charcoal-700">
        <h3 class="text-xs font-bold uppercase font-mono mb-2">Navigation Bar Item Visibility</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
          @foreach([
            'show_nav_about' => '01 About',
            'show_nav_journey' => '02 Journey',
            'show_nav_domains' => '03 What I Do',
            'show_nav_projects' => '04 Projects',
            'show_nav_stack' => '05 Tech Stack',
            'show_nav_beyond' => '06 Beyond Tech',
            'show_nav_philosophy' => '07 Philosophy',
            'show_nav_contact' => '08 Contact',
          ] as $field => $label)
            <label for="{{ $field }}" class="inline-flex items-center gap-2 min-h-[44px]">
              <input id="{{ $field }}" name="{{ $field }}" type="checkbox" value="1" @checked($settings->{$field}) class="w-4 h-4 accent-sky-600" />
              <span>{{ $label }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <!-- Footer Configuration -->
      <div class="pt-3 border-t border-slate-200 dark:border-charcoal-700 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="footer_title" class="block text-xs font-semibold mb-1">Footer Brand Title</label>
          <input id="footer_title" name="footer_title" type="text" x-model="footerTitle" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="footer_tagline" class="block text-xs font-semibold mb-1">Footer Tagline</label>
          <input id="footer_tagline" name="footer_tagline" type="text" value="{{ old('footer_tagline', $settings->footer_tagline) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
      </div>

      <button type="submit" class="w-full min-h-[44px] px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
        Save Appearance Configuration
      </button>
    </form>

    <!-- Live Interactive Preview Panel -->
    <section class="lg:col-span-5 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-4">
      <div class="flex items-center justify-between border-b border-slate-200 dark:border-charcoal-700 pb-2">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Live Visual Token Preview</h2>
        <span class="font-mono text-xs text-slate-500" x-text="font"></span>
      </div>

      <div
        class="p-6 border border-slate-700 rounded transition-colors"
        :style="`background-color: ${theme === 'dark' ? bg : '#F5F6F8'}; color: ${theme === 'dark' ? '#F2F5F8' : '#0C1219'}; font-family: '${font}', sans-serif;`"
      >
        <div class="font-mono text-xs mb-3 flex items-center gap-2" :style="`color: ${theme === 'dark' ? '#94A3B5' : '#475569'}`">
          <span class="inline-block w-2 h-2 rounded-full" :style="`background-color: ${accent}`"></span>
          <span>{{ $profile->professional_title }}</span>
        </div>
        <div class="text-2xl font-extrabold leading-tight tracking-tight mb-3">
          {{ $profile->personal_headline }}<br />
          {{ $profile->headline_second_line }}
          <span :style="`color: ${accent}`">{{ $profile->headline_accent }}</span>
        </div>
        <p class="text-xs mb-5" :style="`color: ${theme === 'dark' ? '#94A3B5' : '#475569'}`">
          {{ \Illuminate\Support\Str::limit($profile->short_bio, 120) }}
        </p>
        <div class="flex gap-2">
          <span class="px-3 py-2 text-xs font-bold rounded" :style="`background-color: ${accent}; color: #05080C`">
            Explore My Journey
          </span>
          <span class="px-3 py-2 text-xs font-bold rounded border border-current opacity-80">
            View Projects
          </span>
        </div>
        <div class="mt-6 pt-3 border-t border-slate-700/40 font-mono text-[11px] opacity-75" x-text="footerTitle"></div>
      </div>
    </section>
  </div>
@endsection
