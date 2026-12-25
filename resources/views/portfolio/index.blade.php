@php
  use App\Support\PortfolioGraphic;

  $theme = $siteSettings->default_theme ?: 'dark';
  $preset = $siteSettings->accent_preset ?: 'electric-blue';
  $pageTitle = optional($seo)->site_title ?: ($profile->full_name . ' | Personal Portfolio');
  $metaDesc = optional($seo)->meta_description ?: $profile->short_bio;
  $ogTitle = optional($seo)->og_title ?: $pageTitle;
  $ogDesc = optional($seo)->og_description ?: $metaDesc;
  $ogImage = optional(optional($seo)->ogMedia)->url ?: optional($profile->photo)->url;
  $faviconUrl = optional($siteSettings->faviconMedia)->url ?: asset('portfolio/favicon.svg');

  $aboutSec = $sections->get('about');
  $whatIDoSec = $sections->get('what_i_do');
  $beyondSec = $sections->get('beyond_tech');
  $philSec = $sections->get('philosophy');
  $contactSec = $sections->get('contact');
  $footerSec = $sections->get('footer');

  $photos = collect(\App\Models\SiteSetting::PHOTO_SECTIONS)
    ->map(fn ($label, $section) => $siteSettings->sectionPhoto($section))
    ->all();
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $theme }}" data-accent="{{ $preset }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $metaDesc }}" />
  @if(optional($seo)->keywords)
    <meta name="keywords" content="{{ $seo->keywords }}" />
  @endif
  <meta name="author" content="{{ $profile->full_name }}" />
  <meta name="robots" content="{{ $isPreview ? 'noindex, nofollow' : (optional($seo)->robots_meta ?: 'index, follow') }}" />
  @if(optional($seo)->canonical_url)
    <link rel="canonical" href="{{ $seo->canonical_url }}" />
  @endif

  <!-- Open Graph & Twitter Metadata -->
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="id_ID" />
  <meta property="og:title" content="{{ $ogTitle }}" />
  <meta property="og:description" content="{{ $ogDesc }}" />
  <meta property="og:url" content="{{ url('/') }}" />
  @if($ogImage)
    <meta property="og:image" content="{{ $ogImage }}" />
  @endif
  <meta name="twitter:card" content="{{ optional($seo)->twitter_card ?: 'summary_large_image' }}" />
  <meta name="twitter:title" content="{{ $ogTitle }}" />
  <meta name="twitter:description" content="{{ $ogDesc }}" />

  <link rel="icon" href="{{ $faviconUrl }}" />
  <link rel="stylesheet" href="{{ asset('portfolio/styles.css') }}?v={{ filemtime(public_path('portfolio/styles.css')) }}" />

  <style>
    body {
      font-family: "{{ $siteSettings->typography ?: 'Manrope' }}", "Manrope", "Inter", "Segoe UI", system-ui, sans-serif;
    }
    @if($siteSettings->accent_preset === 'custom' && $siteSettings->primary_accent)
      html[data-theme="dark"] {
        --accent: {{ $siteSettings->primary_accent }};
        --accent-text: {{ $siteSettings->primary_accent }};
      }
    @endif
    @if($siteSettings->background_color && strtoupper($siteSettings->background_color) !== '#090B0E')
      html[data-theme="dark"] {
        --bg-canvas: {{ $siteSettings->background_color }};
      }
    @endif
  </style>

  @if(! $seo || $seo->enable_person_schema)
    @php
      $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile->full_name,
        'jobTitle' => $profile->professional_title,
        'url' => url('/'),
        'address' => [
          '@type' => 'PostalAddress',
          'addressCountry' => $profile->location,
        ],
        'sameAs' => $socialLinks->pluck('url')->filter(fn($u) => str_starts_with((string)$u, 'http'))->values()->all(),
      ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @endif

  @include('portfolio.partials.motion-head')
  <script src="{{ asset('portfolio/portfolio.js') }}?v={{ filemtime(public_path('portfolio/portfolio.js')) }}" defer></script>
</head>
<body>
  <a href="#mainContent" class="skip-link">Skip to main content</a>
  <div class="page-backdrop" aria-hidden="true"><div class="page-backdrop-marks" data-backdrop></div></div>

  @if($isPreview)
    <div role="region" aria-label="Draft Preview Mode Banner" style="background:#0369a1;color:#ffffff;padding:10px 20px;font-size:0.82rem;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;border-bottom:1px solid #38bdf8;">
      <span class="mono"><strong>SIGNED PREVIEW MODE:</strong> Unpublished draft projects and timeline entries are visible only via this expiring preview token.</span>
      @auth
        <a href="{{ route('admin.dashboard') }}" style="color:#ffffff;font-weight:700;text-decoration:underline;">Return to CMS Dashboard</a>
      @endauth
    </div>
  @endif

  <!-- ARCHITECTURAL HEADER -->
  <header class="site-header">
    <div class="container header-bar">
      <a href="#hero" class="brand-link">
        @if($siteSettings->logoMedia)
          <img src="{{ $siteSettings->logoMedia->url }}" alt="{{ $profile->display_name }}" width="34" height="34" style="width:34px;height:34px;object-fit:contain;" />
        @else
          <span class="brand-monogram mono">{{ $profile->monogram ?: 'AZ' }}</span>
        @endif
        <span class="brand-text-wrap">
          <span class="brand-name">{{ strtoupper($profile->display_name ?: $profile->full_name) }}</span>
          <span class="brand-role mono">{{ strtoupper($profile->company_name ? ($profile->current_position . ' // ' . $profile->company_name) : $profile->professional_title) }}</span>
        </span>
      </a>

      <nav id="primaryNavContainer" class="nav-container" aria-label="Primary Navigation">
        <ul id="primaryNavList" class="primary-nav-list mono">
          @if($siteSettings->show_nav_about && (! $aboutSec || $aboutSec->is_visible))
            <li><a href="#about">01_ABOUT</a></li>
          @endif
          @if($siteSettings->show_nav_journey && $journeys->isNotEmpty())
            <li><a href="#journey">02_JOURNEY</a></li>
          @endif
          @if($siteSettings->show_nav_domains && (! $whatIDoSec || $whatIDoSec->is_visible))
            <li><a href="#expertise">03_DOMAINS</a></li>
          @endif
          @if($siteSettings->show_nav_projects && $projects->isNotEmpty())
            <li><a href="#projects">04_PROJECTS</a></li>
          @endif
          @if($siteSettings->show_nav_stack && $skillCategories->isNotEmpty())
            <li><a href="#stack">05_STACK</a></li>
          @endif
          @if($siteSettings->show_nav_beyond && (! $beyondSec || $beyondSec->is_visible))
            <li><a href="#beyond">06_BEYOND</a></li>
          @endif
          @if($siteSettings->show_nav_contact && (! $contactSec || $contactSec->is_visible))
            <li><a href="#contact">07_CONTACT</a></li>
          @endif
        </ul>
      </nav>

      <div class="header-actions">
        <button
          type="button"
          id="btnThemeSwitch"
          class="btn icon-only-btn"
          aria-label="Switch color theme"
          title="Switch color theme"
        >
          <svg class="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4.5" />
            <line x1="12" y1="2.5" x2="12" y2="4.5" />
            <line x1="12" y1="19.5" x2="12" y2="21.5" />
            <line x1="5.28" y1="5.28" x2="6.7" y2="6.7" />
            <line x1="17.3" y1="17.3" x2="18.72" y2="18.72" />
            <line x1="2.5" y1="12" x2="4.5" y2="12" />
            <line x1="19.5" y1="12" x2="21.5" y2="12" />
            <line x1="5.28" y1="18.72" x2="6.7" y2="17.3" />
            <line x1="17.3" y1="6.7" x2="18.72" y2="5.28" />
          </svg>
          <svg class="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
          </svg>
        </button>
        <button
          type="button"
          id="btnMobileMenu"
          class="btn icon-only-btn mobile-menu-btn"
          aria-label="Toggle navigation menu"
          aria-expanded="false"
          aria-controls="primaryNavContainer"
        >
          <svg class="menu-icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" aria-hidden="true">
            <line x1="4" y1="7" x2="20" y2="7" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="17" x2="20" y2="17" />
          </svg>
          <svg class="menu-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" aria-hidden="true">
            <line x1="6" y1="6" x2="18" y2="18" />
            <line x1="18" y1="6" x2="6" y2="18" />
          </svg>
        </button>
      </div>
    </div>
  </header>

  <main id="mainContent">
    <!-- A. HERO SECTION -->
    <section id="hero" class="hero-section {{ $photos['hero'] ? 'has-photo' : '' }}">
      @include('portfolio.partials.section-photo', ['photo' => $photos['hero'], 'eager' => true])
      <div class="container">
        <div class="hero-frame">
          <div class="hero-main-col">
            <div data-drift="0.05">
              <div class="founder-status-line mono">
                <span class="status-role-badge">
                  <span class="status-dot" aria-hidden="true"></span>
                  <span>{{ $profile->professional_title }}</span>
                </span>
                <span class="status-loc">{{ $profile->location }}</span>
              </div>

              <h1 class="hero-h1">
                <span class="hero-line">{{ $profile->personal_headline }}</span>
                <span class="hero-line"><span>{{ $profile->headline_second_line }} </span><span class="accent-word">{{ $profile->headline_accent }}</span></span>
              </h1>

              <p class="hero-subheadline">{{ $profile->short_bio }}</p>

              <div class="hero-cta-row">
                @if($journeys->isNotEmpty())
                  <a href="#journey" class="btn btn-accent">Explore My Journey</a>
                @endif
                @if($projects->isNotEmpty())
                  <a href="#projects" class="btn">View Projects</a>
                @endif
              </div>
            </div>

            <a href="#about" class="scroll-cue mono">
              <span class="scroll-line" aria-hidden="true"></span>
              <span>SCROLL TO STORY</span>
            </a>
          </div>

          <div class="hero-portrait-col">
            <div id="heroReticleBox" class="reticle-box" data-drift="-0.1">
              <div class="portrait-aspect" data-parallax-frame>
                @if($profile->photo)
                  <img
                    src="{{ $profile->photo->url }}"
                    @if($profile->photo->srcset) srcset="{{ $profile->photo->srcset }}" sizes="(max-width: 760px) 300px, 360px" @endif
                    alt="{{ $profile->photo->alt_text ?: $profile->full_name }}"
                    width="440"
                    height="550"
                    fetchpriority="high"
                  />
                @else
                  <img
                    src="{{ PortfolioGraphic::portraitPlaceholderDataUri($profile->monogram) }}"
                    alt="Placeholder foto profil profesional {{ $profile->full_name }}"
                    width="440"
                    height="550"
                    fetchpriority="high"
                  />
                @endif
              </div>
              <div class="portrait-footer mono">
                <span>{{ $profile->photo ? strtoupper($profile->display_name) : 'PROFILE PHOTO PLACEHOLDER' }}</span>
                <span>{{ strtoupper($profile->location) }}</span>
              </div>
            </div>
          </div>

          <aside class="hero-meta-rail" aria-label="Founder Quick Profile">
            <div class="meta-item">
              <span class="meta-key mono">IDENTITY</span>
              <div class="meta-val">{{ $profile->full_name }}</div>
            </div>
            <div class="meta-item">
              <span class="meta-key mono">CURRENT VENTURE</span>
              <div class="meta-val">{{ $profile->company_name ? ($profile->current_position . ' of ' . $profile->company_name) : $profile->professional_title }}</div>
            </div>
            @if(! empty($profile->education_items))
              <div class="meta-item">
                <span class="meta-key mono">EDUCATION PATH</span>
                @foreach($profile->education_items as $edu)
                  <div class="meta-sub">
                    <strong>{{ $edu['school'] ?? '' }}</strong>
                    @if(!empty($edu['program']) || !empty($edu['period']))
                      ({{ collect([$edu['program'] ?? null, $edu['period'] ?? null])->filter()->implode(', ') }})
                    @endif
                  </div>
                @endforeach
              </div>
            @endif
            <div class="meta-item">
              <span class="meta-key mono">LOCATION</span>
              <div class="meta-val">{{ $profile->location }}</div>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- B. ABOUT ME -->
    @if(! $aboutSec || $aboutSec->is_visible)
      <section id="about" class="section-block">
        <div class="container">
          <div class="about-grid">
            <div>
              <span class="section-index-label mono" data-reveal>{{ optional($aboutSec)->section_label ?: '01 / ABOUT ME' }}</span>
              <h2 class="section-title" data-split="title">{{ optional($aboutSec)->heading ?: 'More Than Just a Developer.' }}</h2>
              @if(count($profile->positioning_array) > 0)
                <ul class="positioning-list" aria-label="Personal Positioning">
                  @foreach($profile->positioning_array as $idx => $pos)
                    <li data-reveal>
                      <span>{{ $pos }}</span>
                      <span class="mono">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>

            <div>
              <div class="narrative-prose" data-reveal-children>
                @if(optional($aboutSec)->description)
                  {!! $aboutSec->description !!}
                @elseif($profile->full_bio)
                  @foreach(array_filter(preg_split('/\r\n\r\n|\n\n/', $profile->full_bio)) as $para)
                    <p>{{ trim($para) }}</p>
                  @endforeach
                @endif
              </div>

              @if(is_array(optional($aboutSec)->structured_items) && count($aboutSec->structured_items) > 0)
                <div class="about-pillars" data-reveal-children>
                  @foreach($aboutSec->structured_items as $pillar)
                    <div>
                      <h3 style="font-size:1rem;font-weight:800;margin-bottom:6px;">{{ $pillar['title'] ?? '' }}</h3>
                      <p style="font-size:0.88rem;color:var(--text-secondary);">{{ $pillar['detail'] ?? '' }}</p>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- C. MY JOURNEY -->
    @if($journeys->isNotEmpty())
      @php $defaultJIdx = $journeys->count() - 1; @endphp
      <section id="journey" class="section-block">
        <div class="container">
          <div class="journey-header-row">
            <div>
              <span class="section-index-label mono" data-reveal>02 / MY JOURNEY</span>
              <h2 class="section-title" data-split="title">A Non-Linear Path Into Technology.</h2>
            </div>
            <p style="max-width:46ch;font-size:0.86rem;color:var(--text-secondary);">
              Kerangka waktu perjalanan pendidikan, eksplorasi mandiri, dan pembangunan produk yang dikelola langsung melalui CMS.
            </p>
          </div>

          <div class="timeline-tabs" data-reveal role="tablist" aria-label="Timeline Periods" style="--journey-cols: {{ min(4, max(1, $journeys->count())) }};">
            @foreach($journeys as $idx => $j)
              <button
                type="button"
                role="tab"
                id="jtab-{{ $idx }}"
                aria-selected="{{ $idx === $defaultJIdx ? 'true' : 'false' }}"
                aria-controls="jpanel-{{ $idx }}"
                data-journey-tab="{{ $idx }}"
                class="timeline-tab-btn"
              >
                <div class="mono" style="font-size:0.76rem;color:var(--accent-text);margin-bottom:4px;">
                  {{ $j->year_range }}
                  @if($j->status !== 'published')
                    <span>[DRAFT]</span>
                  @endif
                </div>
                <div style="font-weight:800;font-size:0.95rem;">{{ $j->title }}</div>
              </button>
            @endforeach
          </div>

          <div class="timeline-layout">
            <div data-reveal>
              @foreach($journeys as $idx => $j)
                <div
                  id="jpanel-{{ $idx }}"
                  role="tabpanel"
                  aria-labelledby="jtab-{{ $idx }}"
                  data-journey-panel="{{ $idx }}"
                  class="timeline-spotlight {{ $idx === $defaultJIdx ? '' : 'hidden' }}"
                >
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                    <span class="mono" style="font-size:0.8rem;color:var(--accent-text);">{{ $j->year_range }}</span>
                    <span class="mono" style="font-size:0.74rem;color:var(--text-secondary);">{{ strtoupper($j->category) }}</span>
                  </div>
                  <h3 style="font-size:1.55rem;font-weight:800;margin:8px 0 16px;">{{ $j->title }}</h3>
                  <ul style="list-style:none;display:flex;flex-direction:column;gap:12px;">
                    @foreach($j->bullet_points as $pt)
                      <li style="padding-left:16px;border-left:2px solid var(--accent);color:var(--text-secondary);">{{ $pt }}</li>
                    @endforeach
                  </ul>
                </div>
              @endforeach
            </div>

            <div class="timeline-vertical-track" data-timeline aria-label="Chronological Summary">
              @foreach($journeys as $idx => $j)
                <div data-reveal data-journey-node="{{ $idx }}" class="track-node {{ $idx === $defaultJIdx ? 'is-current' : '' }}">
                  <div class="mono" style="font-size:0.76rem;color:var(--accent-text);">{{ $j->year_range }}</div>
                  <div style="font-weight:700;margin-bottom:4px;">{{ $j->title }}</div>
                  <p style="font-size:0.86rem;color:var(--text-secondary);">{{ $j->bullet_points[0] ?? '' }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- D. WHAT I DO -->
    @if($whatIDoSec && $whatIDoSec->is_visible && is_array($whatIDoSec->structured_items))
      <section id="expertise" class="section-block">
        <div class="container">
          <span class="section-index-label mono" data-reveal>{{ $whatIDoSec->section_label }}</span>
          <h2 class="section-title" data-split="title">{{ $whatIDoSec->heading }}</h2>
          @if($whatIDoSec->subtitle)
            <p style="max-width:60ch;color:var(--text-secondary);margin-top:10px;">{{ $whatIDoSec->subtitle }}</p>
          @endif

          <div class="domains-matrix">
            @foreach($whatIDoSec->structured_items as $idx => $dom)
              <article class="domain-cell" data-reveal>
                <span class="mono" style="font-size:0.78rem;color:var(--accent-text);">{{ $dom['index'] ?? str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3 style="font-size:1.35rem;font-weight:800;margin:8px 0 10px;">{{ $dom['title'] ?? '' }}</h3>
                <p style="font-size:0.92rem;color:var(--text-secondary);">{{ $dom['summary'] ?? ($dom['detail'] ?? '') }}</p>
                @if(!empty($dom['items']) && is_array($dom['items']))
                  <ul class="domain-list">
                    @foreach($dom['items'] as $cap)
                      <li>{{ $cap }}</li>
                    @endforeach
                  </ul>
                @endif
              </article>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <!-- E. FEATURED PROJECTS -->
    @if($projects->isNotEmpty())
      <section id="projects" class="section-block">
        <div class="container">
          <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:18px;">
            <div>
              <span class="section-index-label mono" data-reveal>04 / FEATURED PROJECTS</span>
              <h2 class="section-title" data-split="title">Systems, SaaS &amp; Network Platforms.</h2>
            </div>
            <p style="max-width:40ch;font-size:0.9rem;color:var(--text-secondary);">
              Showcase proyek perangkat lunak, layanan digital, serta sistem otomasi jaringan yang terhubung langsung dengan database CMS.
            </p>
          </div>

          <div class="projects-list">
            @foreach($projects as $idx => $proj)
              @php
                $numStr = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                $imgSrc = $proj->featuredMedia
                  ? $proj->featuredMedia->url
                  : PortfolioGraphic::projectSchematicDataUri($proj->diagram_type ?: 'ecosystem', $numStr, $proj->title);
                $detailUrl = (! $proj->is_published && $isPreview)
                  ? \Illuminate\Support\Facades\URL::temporarySignedRoute('portfolio.project.preview', now()->addMinutes(60), ['project' => $proj->slug])
                  : route('portfolio.project.show', $proj->slug);
              @endphp
              <article class="project-row">
                <div class="project-num mono" data-reveal>{{ $numStr }}</div>
                <div class="project-preview-box" data-reveal="wipe" data-parallax-frame="{{ $proj->featuredMedia ? 'screenshot' : 'drawing' }}">
                  <img
                    src="{{ $imgSrc }}"
                    @if(optional($proj->featuredMedia)->srcset) srcset="{{ $proj->featuredMedia->srcset }}" sizes="(max-width: 640px) 100vw, (max-width: 1020px) 80vw, 340px" @endif
                    alt="Pratinjau proyek {{ $proj->title }}"
                    width="560"
                    height="340"
                    loading="lazy"
                  />
                </div>
                <div class="project-content-col" data-reveal>
                  <div class="project-top-meta">
                    <span class="mono" style="font-size:0.76rem;color:var(--text-secondary);">
                      {{ $proj->category }}
                      @if(! $proj->is_published)
                        <strong style="color:var(--accent-text);">[DRAFT PREVIEW]</strong>
                      @endif
                    </span>
                    <span class="status-tag mono">{{ $proj->project_status }}</span>
                  </div>
                  <h3 style="font-size:1.5rem;font-weight:800;margin-bottom:8px;">{{ $proj->title }}</h3>
                  <p style="color:var(--text-secondary);font-size:0.95rem;margin-bottom:10px;">{{ $proj->short_description }}</p>
                  @if($proj->role)
                    <div style="font-size:0.85rem;"><strong>Role:</strong> <span style="color:var(--text-secondary);">{{ $proj->role }}</span></div>
                  @endif

                  @if(count($proj->tech_array) > 0)
                    <ul class="stack-tags-inline mono" aria-label="Teknologi {{ $proj->title }}">
                      @foreach($proj->tech_array as $tech)
                        <li>{{ $tech }}</li>
                      @endforeach
                    </ul>
                  @endif

                  <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:14px;">
                    <a href="{{ $detailUrl }}" class="btn btn-compact">Read Case Study</a>
                    @if($proj->project_url)
                      <a href="{{ $proj->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-compact btn-accent">Visit Live Project</a>
                    @endif
                    @if($proj->github_url)
                      <a href="{{ $proj->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-compact">GitHub Repository</a>
                    @endif
                  </div>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <!-- F. TECHNOLOGY STACK -->
    @if($skillCategories->isNotEmpty())
      <section id="stack" class="section-block">
        <div class="container">
          <span class="section-index-label mono" data-reveal>05 / TECHNOLOGY STACK</span>
          <h2 class="section-title" data-split="title">Tools, Languages &amp; Infrastructure.</h2>
          <p style="max-width:60ch;color:var(--text-secondary);margin-top:10px;">
            Teknologi yang digunakan dan dieksplorasi dalam pengembangan perangkat lunak, basis data, virtualisasi server, serta perangkat jaringan optik.
          </p>

          <div class="stack-filter-bar" role="group" aria-label="Filter Technology Stack">
            <button type="button" class="btn btn-compact stack-filter-btn" aria-pressed="true" data-stack-filter="All">All</button>
            @foreach($skillCategories as $cat)
              <button type="button" class="btn btn-compact stack-filter-btn" aria-pressed="false" data-stack-filter="{{ $cat->name }}">
                {{ $cat->name }}
              </button>
            @endforeach
          </div>

          <div class="tech-wall">
            @foreach($skillCategories as $cat)
              <div class="tech-band" data-stack-band="{{ $cat->name }}">
                <div class="mono" style="font-size:0.8rem;color:var(--accent-text);font-weight:700;">
                  {{ strtoupper($cat->name) }}
                </div>
                <ul class="tech-items-flow">
                  @foreach($cat->skills as $sk)
                    <li class="tech-word" data-reveal>
                      @if($sk->iconMedia)
                        <img src="{{ $sk->iconMedia->url }}" alt="" width="22" height="22" style="width:22px;height:22px;object-fit:contain;" />
                      @endif
                      <span>{{ $sk->name }}</span>
                      <span class="tech-word-sep mono" aria-hidden="true">/</span>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <!-- G. BEYOND TECHNOLOGY -->
    @if($beyondSec && $beyondSec->is_visible)
      <section id="beyond" class="section-block">
        <div class="container">
          <span class="section-index-label mono" data-reveal>{{ $beyondSec->section_label }}</span>
          <h2 class="section-title" data-split="title">{{ $beyondSec->heading }}</h2>
          @if($beyondSec->subtitle)
            <p style="max-width:58ch;color:var(--text-secondary);margin-top:10px;">{{ $beyondSec->subtitle }}</p>
          @endif

          <div class="beyond-split">
            <div>
              @if($beyondSec->description)
                <div style="color:var(--text-secondary);margin-bottom:18px;">{!! $beyondSec->description !!}</div>
              @endif
              @if(is_array($beyondSec->structured_items))
                <ul class="interests-list">
                  @foreach($beyondSec->structured_items as $idx => $interest)
                    <li data-reveal>
                      <div style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;">
                        <strong style="font-size:1.02rem;">{{ $interest['title'] ?? '' }}</strong>
                        <span class="mono" style="font-size:0.75rem;color:var(--accent-text);">0{{ $idx + 1 }}</span>
                      </div>
                      <p style="font-size:0.88rem;color:var(--text-secondary);margin-top:4px;">{{ $interest['detail'] ?? '' }}</p>
                    </li>
                  @endforeach
                </ul>
              @endif
            </div>

            <div>
              @if($beyondMedia->isNotEmpty())
                <div class="gallery-grid">
                  @foreach($beyondMedia as $m)
                    <figure class="gallery-item" data-reveal>
                      <div class="gallery-img-box" data-parallax-frame>
                        <img src="{{ $m->url }}" @if($m->srcset) srcset="{{ $m->srcset }}" sizes="{{ $loop->first ? '(max-width: 920px) 100vw, 680px' : '(max-width: 580px) 100vw, (max-width: 920px) 50vw, 330px' }}" @endif alt="{{ $m->alt_text ?: $m->title }}" width="640" height="400" loading="lazy" />
                      </div>
                      <figcaption style="padding:14px 16px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:4px;">
                          <span class="mono" style="font-size:0.74rem;color:var(--accent-text);">{{ strtoupper($m->extension) }} // {{ $m->human_size }}</span>
                          <button
                            type="button"
                            class="btn btn-compact"
                            data-lightbox-src="{{ $m->large_url }}"
                            data-lightbox-title="{{ $m->title }}"
                            data-lightbox-alt="{{ $m->alt_text ?: $m->title }}"
                            data-lightbox-caption="{{ $m->alt_text }}"
                          >
                            View Full
                          </button>
                        </div>
                        <strong style="font-size:0.95rem;display:block;">{{ $m->title }}</strong>
                      </figcaption>
                    </figure>
                  @endforeach
                </div>
              @else
                <div class="state-notice" role="status">
                  <strong>Visual Gallery Ready for Uploads</strong>
                  <p style="font-size:0.88rem;color:var(--text-secondary);margin-top:6px;">
                    Photography, videography frames, and drone visuals uploaded through the CMS Media Library automatically appear in this gallery.
                  </p>
                </div>
              @endif
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- H. PERSONAL PHILOSOPHY -->
    @if($philSec && $philSec->is_visible)
      <section id="philosophy" class="section-block {{ $photos['philosophy'] ? 'has-photo' : '' }}">
        @include('portfolio.partials.section-photo', ['photo' => $photos['philosophy']])
        <div class="container">
          <div class="philosophy-box">
            <span class="section-index-label mono" data-reveal>{{ $philSec->section_label }}</span>
            <h2 class="philosophy-headline" data-split="title">{{ $philSec->heading }}</h2>
            <div class="philosophy-quote" data-split="scroll">
              {!! $philSec->description !!}
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- I. CONTACT -->
    @if($contactSec && $contactSec->is_visible)
      <section id="contact" class="section-block {{ $photos['contact'] ? 'has-photo' : '' }}">
        @include('portfolio.partials.section-photo', ['photo' => $photos['contact']])
        <div class="container">
          <span class="section-index-label mono" data-reveal>{{ $contactSec->section_label }}</span>
          <h2 class="section-title" data-split="title">{{ $contactSec->heading }}</h2>
          @if($contactSec->subtitle)
            <p style="max-width:64ch;color:var(--text-secondary);margin-top:12px;">{{ $contactSec->subtitle }}</p>
          @endif

          <div class="contact-grid">
            <div>
              @if($socialLinks->isNotEmpty())
                <div class="channels-table">
                  @foreach($socialLinks as $soc)
                    <div class="channel-row" data-reveal>
                      <div>
                        <div class="mono" style="font-size:0.74rem;color:var(--text-secondary);">{{ strtoupper($soc->platform) }}</div>
                        <div style="font-weight:700;font-size:0.95rem;">{{ $soc->display_value ?: $soc->url }}</div>
                      </div>
                      <a href="{{ $soc->url }}" target="_blank" rel="noopener noreferrer" class="btn btn-compact">
                        Connect
                      </a>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="state-notice" role="status">
                  <strong>Direct Contact Channels</strong>
                  <p style="font-size:0.88rem;color:var(--text-secondary);margin-top:6px;">
                    @if($profile->email)
                      Reach out directly via <a href="mailto:{{ $profile->email }}" style="color:var(--accent-text);font-weight:700;">{{ $profile->email }}</a>.
                    @else
                      Official social media and contact links can be published anytime from the CMS Social Media settings.
                    @endif
                  </p>
                </div>
              @endif
            </div>

            <div class="panel-form" data-reveal>
              <span class="mono" style="font-size:0.75rem;color:var(--accent-text);">COLLABORATION &amp; VENTURES</span>
              <h3 style="font-size:1.3rem;font-weight:800;margin:8px 0 12px;">{{ $profile->company_name ?: 'MediaTech Digital' }}</h3>
              <p style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:18px;">
                Fokus pada pengembangan aplikasi web, sistem billing &amp; otomasi jaringan ISP/RT-RW Net, serta integrasi infrastruktur digital di {{ $profile->location }}.
              </p>
              @if($projects->isNotEmpty())
                <a href="#projects" class="btn btn-accent">Review Featured Systems</a>
              @endif
            </div>
          </div>
        </div>
      </section>
    @endif
  </main>

  <!-- FOOTER -->
  @if(! $footerSec || $footerSec->is_visible)
    <footer class="site-footer">
      <div class="container footer-row">
        <div>
          <strong>{{ $siteSettings->footer_title ?: $profile->full_name }}</strong>
          <span class="mono">/ {{ $siteSettings->footer_tagline ?: $profile->professional_title }}</span>
        </div>
        <div class="mono">{{ strtoupper($profile->location) }}</div>
      </div>
    </footer>
  @endif

  <!-- LIGHTBOX DIALOG -->
  <dialog id="mediaLightboxModal" class="app-dialog" aria-labelledby="lightboxModalTitle">
    <div class="dialog-header">
      <h3 id="lightboxModalTitle" style="font-size:1.1rem;font-weight:800;"></h3>
      <button type="button" id="btnCloseLightbox" class="btn btn-compact mono">Close (Esc)</button>
    </div>
    <div class="dialog-content">
      <img id="lightboxModalImg" src="" alt="" width="800" height="500" style="width:100%;height:auto;display:block;border:1px solid var(--border-grid);" />
      <p id="lightboxModalCaption" style="color:var(--text-secondary);font-size:0.9rem;margin-top:12px;"></p>
    </div>
  </dialog>
</body>
</html>
