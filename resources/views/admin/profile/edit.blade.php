@extends('admin.layouts.app')

@section('title', 'Profile Management')
@section('breadcrumb', 'Profile')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Profile Management</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Manage personal identity, founder positioning, education path, and hero headline displayed on the public portfolio.
    </p>
  </div>

  <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-8 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-5">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
          Core Identity &amp; Hero Headline
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="sm:col-span-1">
            <label for="full_name" class="block text-xs font-semibold mb-1.5">Full Name</label>
            <input id="full_name" name="full_name" type="text" required value="{{ old('full_name', $profile->full_name) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div class="sm:col-span-1">
            <label for="display_name" class="block text-xs font-semibold mb-1.5">Display Name</label>
            <input id="display_name" name="display_name" type="text" required value="{{ old('display_name', $profile->display_name) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div class="sm:col-span-1">
            <label for="monogram" class="block text-xs font-semibold mb-1.5">Monogram Badge</label>
            <input id="monogram" name="monogram" type="text" required value="{{ old('monogram', $profile->monogram) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label for="professional_title" class="block text-xs font-semibold mb-1.5">Professional Title</label>
            <input id="professional_title" name="professional_title" type="text" required value="{{ old('professional_title', $profile->professional_title) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="current_position" class="block text-xs font-semibold mb-1.5">Current Position</label>
            <input id="current_position" name="current_position" type="text" value="{{ old('current_position', $profile->current_position) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="company_name" class="block text-xs font-semibold mb-1.5">Company / Venture</label>
            <input id="company_name" name="company_name" type="text" value="{{ old('company_name', $profile->company_name) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label for="personal_headline" class="block text-xs font-semibold mb-1.5">Hero Line 1</label>
            <input id="personal_headline" name="personal_headline" type="text" required value="{{ old('personal_headline', $profile->personal_headline) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="headline_second_line" class="block text-xs font-semibold mb-1.5">Hero Line 2 Prefix</label>
            <input id="headline_second_line" name="headline_second_line" type="text" required value="{{ old('headline_second_line', $profile->headline_second_line) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="headline_accent" class="block text-xs font-semibold mb-1.5">Hero Accent Word</label>
            <input id="headline_accent" name="headline_accent" type="text" required value="{{ old('headline_accent', $profile->headline_accent) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
        </div>

        <div>
          <label for="short_bio" class="block text-xs font-semibold mb-1.5">Short Biography (Hero Subheadline)</label>
          <textarea id="short_bio" name="short_bio" rows="3" required class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('short_bio', $profile->short_bio) }}</textarea>
        </div>

        <div>
          <label for="full_bio" class="block text-xs font-semibold mb-1.5">Full Biography Narrative</label>
          <textarea id="full_bio" name="full_bio" rows="6" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm">{{ old('full_bio', $profile->full_bio) }}</textarea>
        </div>

        <div>
          <label for="positioning_items" class="block text-xs font-semibold mb-1.5">Professional Positioning List (One role per line)</label>
          <textarea id="positioning_items" name="positioning_items" rows="5" class="w-full p-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono">{{ old('positioning_items', $profile->positioning_items) }}</textarea>
        </div>

        <!-- Education Information -->
        <div class="pt-4 border-t border-slate-200 dark:border-charcoal-700 space-y-3">
          <h3 class="text-xs font-bold uppercase font-mono">Education Information</h3>
          @php
            $eduList = old('edu_school')
              ? collect(old('edu_school'))->map(fn($s, $i) => ['school' => $s, 'program' => old('edu_program.'.$i), 'period' => old('edu_period.'.$i)])->toArray()
              : ($profile->education_items ?? []);
            while (count($eduList) < 3) {
              $eduList[] = ['school' => '', 'program' => '', 'period' => ''];
            }
          @endphp
          @foreach($eduList as $idx => $edu)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label for="edu_school_{{ $idx }}" class="block text-[11px] font-mono text-slate-500 mb-1">Institution {{ $idx + 1 }}</label>
                <input id="edu_school_{{ $idx }}" name="edu_school[]" type="text" value="{{ $edu['school'] ?? '' }}" placeholder="Institution name" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
              </div>
              <div>
                <label for="edu_program_{{ $idx }}" class="block text-[11px] font-mono text-slate-500 mb-1">Program / Major</label>
                <input id="edu_program_{{ $idx }}" name="edu_program[]" type="text" value="{{ $edu['program'] ?? '' }}" placeholder="Major" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
              </div>
              <div>
                <label for="edu_period_{{ $idx }}" class="block text-[11px] font-mono text-slate-500 mb-1">Year / Status</label>
                <input id="edu_period_{{ $idx }}" name="edu_period[]" type="text" value="{{ $edu['period'] ?? '' }}" placeholder="e.g. Lulus 2023 / Ongoing" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Right Column: Photo, Location & Contact -->
      <div class="lg:col-span-4 space-y-6">
        <div class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-4">
          <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
            Profile Portrait
          </h2>
          @if($profile->photo)
            <div class="border border-slate-200 dark:border-charcoal-700 p-2">
              <img src="{{ $profile->photo->url }}" alt="{{ $profile->full_name }}" width="320" height="400" class="w-full h-56 object-cover" />
            </div>
            <label for="clear_profile_photo" class="inline-flex items-center gap-2 text-xs text-rose-600 dark:text-rose-400 min-h-[44px]">
              <input id="clear_profile_photo" name="clear_profile_photo" type="checkbox" value="1" />
              <span>Revert to monogram placeholder</span>
            </label>
          @else
            <div class="p-4 border border-dashed border-slate-300 dark:border-charcoal-700 text-xs text-slate-500 font-mono">
              Currently displaying clean AZ architectural placeholder on frontend.
            </div>
          @endif

          <div>
            <label for="profile_photo" class="block text-xs font-semibold mb-1.5">Upload New Portrait (JPG, PNG, WEBP)</label>
            <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs" />
          </div>

          <div>
            <label for="profile_media_id" class="block text-xs font-semibold mb-1.5">Or Select Existing Media</label>
            <select id="profile_media_id" name="profile_media_id" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-white dark:bg-charcoal-950 rounded text-sm">
              <option value="">-- None (Use Placeholder) --</option>
              @foreach($mediaItems as $m)
                <option value="{{ $m->id }}" @selected(old('profile_media_id', $profile->profile_media_id) == $m->id)>
                  {{ $m->title }} ({{ strtoupper($m->extension) }})
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-4 sm:p-6 space-y-4">
          <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
            Location &amp; Direct Contact
          </h2>
          <div>
            <label for="location" class="block text-xs font-semibold mb-1.5">Location</label>
            <input id="location" name="location" type="text" required value="{{ old('location', $profile->location) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="email" class="block text-xs font-semibold mb-1.5">Public Email (Optional)</label>
            <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>
          <div>
            <label for="phone" class="block text-xs font-semibold mb-1.5">Phone / WhatsApp Number (Optional)</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $profile->phone) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
          </div>

          <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-semibold text-sm rounded">
            Save Profile Information
          </button>
        </div>
      </div>
    </div>
  </form>
@endsection
