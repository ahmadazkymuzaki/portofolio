@php
  use App\Support\PortfolioGraphic;

  $theme = $siteSettings->default_theme ?: 'dark';
  $preset = $siteSettings->accent_preset ?: 'electric-blue';
  $pageTitle = $project->seo_title ?: ($project->title . ' | ' . $profile->full_name);
  $metaDesc = $project->seo_description ?: $project->short_description;
  $faviconUrl = optional($siteSettings->faviconMedia)->url ?: asset('portfolio/favicon.svg');
  $coverUrl = $project->featuredMedia
    ? $project->featuredMedia->url
    : PortfolioGraphic::projectSchematicDataUri($project->diagram_type ?: 'ecosystem', 'CASE', $project->title);
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="{{ $theme }}" data-accent="{{ $preset }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $metaDesc }}" />
  <meta name="robots" content="{{ $isPreview || ! $project->is_published ? 'noindex, nofollow' : 'index, follow' }}" />
  <meta property="og:type" content="article" />
  <meta property="og:title" content="{{ $pageTitle }}" />
  <meta property="og:description" content="{{ $metaDesc }}" />
  @if($project->featuredMedia)
    <meta property="og:image" content="{{ $project->featuredMedia->url }}" />
  @endif

  <link rel="icon" href="{{ $faviconUrl }}" />
  <link rel="stylesheet" href="{{ asset('portfolio/styles.css') }}?v={{ filemtime(public_path('portfolio/styles.css')) }}" />
  @include('portfolio.partials.motion-head')
  <script src="{{ asset('portfolio/portfolio.js') }}?v={{ filemtime(public_path('portfolio/portfolio.js')) }}" defer></script>
</head>
<body>
  <a href="#projectMain" class="skip-link">Skip to project details</a>
  <div class="page-backdrop" aria-hidden="true"><div class="page-backdrop-marks" data-backdrop></div></div>

  @if($isPreview)
    <div role="region" aria-label="Project Draft Preview Banner" style="background:#0369a1;color:#ffffff;padding:10px 20px;font-size:0.82rem;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;">
      <span class="mono"><strong>SIGNED PROJECT PREVIEW:</strong> Status = {{ $project->is_published ? 'Published' : 'Draft (Hidden from public)' }}</span>
      @auth
        <a href="{{ route('admin.projects.edit', $project) }}" style="color:#ffffff;font-weight:700;text-decoration:underline;">Back to Project Editor</a>
      @endauth
    </div>
  @endif

  <header class="site-header">
    <div class="container header-bar">
      <a href="{{ route('portfolio.home') }}" class="brand-link">
        <span class="brand-monogram mono">{{ $profile->monogram ?: 'AZ' }}</span>
        <span class="brand-text-wrap">
          <span class="brand-name">{{ strtoupper($profile->full_name) }}</span>
          <span class="brand-role mono">CASE STUDY // {{ strtoupper($project->slug) }}</span>
        </span>
      </a>
      <div class="header-actions">
        <a href="{{ route('portfolio.home') }}#projects" class="btn btn-compact mono">Back to Portfolio</a>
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
      </div>
    </div>
  </header>

  <main id="projectMain" class="section-block">
    <div class="container" style="max-width:980px;">
      <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
        <span class="section-index-label mono" style="margin-bottom:0;">{{ strtoupper($project->category ?: 'PROJECT CASE STUDY') }}</span>
        <span class="status-tag mono">{{ $project->project_status }}</span>
      </div>

      <h1 class="hero-h1" style="margin-bottom:16px;">{{ $project->title }}</h1>
      <p class="hero-subheadline" style="max-width:72ch;">{{ $project->short_description }}</p>

      <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px;">
        @if($project->project_url)
          <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent">Visit Live Project</a>
        @endif
        @if($project->github_url)
          <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn">View Source on GitHub</a>
        @endif
      </div>

      <div style="border:1px solid var(--border-grid);background:var(--bg-panel);overflow:hidden;margin-bottom:36px;">
        <img src="{{ $coverUrl }}" @if(optional($project->featuredMedia)->srcset) srcset="{{ $project->featuredMedia->srcset }}" sizes="(max-width: 980px) 100vw, 932px" @endif alt="{{ $project->title }}" width="960" height="580" fetchpriority="high" style="width:100%;height:auto;display:block;" />
      </div>

      <div class="about-grid">
        <div style="border:1px solid var(--border-grid);background:var(--bg-panel);padding:24px;display:flex;flex-direction:column;gap:18px;">
          @if($project->role)
            <div>
              <span class="meta-key mono">MY ROLE</span>
              <div class="meta-val">{{ $project->role }}</div>
            </div>
          @endif
          <div>
            <span class="meta-key mono">PROJECT STATUS</span>
            <div class="meta-val">{{ $project->project_status }}</div>
          </div>
          @if(count($project->tech_array) > 0)
            <div>
              <span class="meta-key mono">TECHNOLOGY STACK</span>
              <ul class="stack-tags-inline mono" style="margin-top:8px;">
                @foreach($project->tech_array as $t)
                  <li>{{ $t }}</li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>

        <div class="space-y-6">
          @if($project->full_description)
            <div class="narrative-prose" data-reveal-children>
              @foreach(array_filter(preg_split('/\r\n\r\n|\n\n/', $project->full_description)) as $para)
                <p>{{ trim($para) }}</p>
              @endforeach
            </div>
          @endif

          @if(count($project->features_array) > 0)
            <div style="margin-top:28px;border-top:1px solid var(--border-grid);padding-top:24px;">
              <h2 class="mono" style="font-size:0.84rem;color:var(--accent-text);margin-bottom:14px;">KEY FEATURES &amp; CAPABILITIES</h2>
              <ul style="list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:10px;">
                @foreach($project->features_array as $feat)
                  <li style="padding:12px 14px;border:1px solid var(--border-grid);background:var(--bg-panel);font-size:0.9rem;">
                    {{ $feat }}
                  </li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>
      </div>

      @if($project->galleryImages->isNotEmpty())
        <div style="margin-top:48px;border-top:1px solid var(--border-grid);padding-top:32px;">
          <h2 class="section-title" style="font-size:1.6rem;margin-bottom:20px;">Project Visual Gallery</h2>
          <div class="gallery-grid">
            @foreach($project->galleryImages as $gImg)
              @if($gImg->media)
                <figure class="gallery-item" data-reveal style="grid-column:span 1;">
                  <div class="gallery-img-box" data-parallax-frame>
                    <img src="{{ $gImg->media->url }}" @if($gImg->media->srcset) srcset="{{ $gImg->media->srcset }}" sizes="(max-width: 580px) 100vw, 460px" @endif alt="{{ $gImg->caption ?: $project->title }}" width="640" height="400" loading="lazy" />
                  </div>
                </figure>
              @endif
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </main>
</body>
</html>
