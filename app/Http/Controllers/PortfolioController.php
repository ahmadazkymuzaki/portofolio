<?php

namespace App\Http\Controllers;

use App\Models\ContentSection;
use App\Models\Journey;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\SeoSetting;
use App\Models\SiteSetting;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function mediaFile(string $path)
    {
        $clean = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        if ($clean === '' || ! Storage::disk('public')->exists($clean)) {
            abort(404);
        }

        $fullPath = Storage::disk('public')->path($clean);
        $mime = Storage::disk('public')->mimeType($clean) ?: 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }

    public function index()
    {
        return $this->renderPortfolio(false);
    }

    public function preview(Request $request)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired preview token.');
        }

        return $this->renderPortfolio(true);
    }

    public function showProject(string $slug)
    {
        $project = Project::with(['featuredMedia', 'galleryImages.media'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderProjectDetail($project, false);
    }

    public function previewProject(Request $request, string $slug)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired project preview token.');
        }

        $project = Project::with(['featuredMedia', 'galleryImages.media'])
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderProjectDetail($project, true);
    }

    public function sitemap()
    {
        $projects = Project::published()->orderBy('display_order')->get();
        $xml = view('portfolio.sitemap', compact('projects'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $seo = SeoSetting::where('page_key', 'global')->first();
        if ($seo && ! empty(trim((string) $seo->custom_robots_txt))) {
            $txt = trim($seo->custom_robots_txt) . "\n";
        } else {
            $txt = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /preview\n\nSitemap: " . url('/sitemap.xml') . "\n";
        }

        return response($txt, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function renderPortfolio(bool $isPreview)
    {
        $siteSettings = SiteSetting::with(['logoMedia', 'faviconMedia', 'heroBgMedia', 'philosophyBgMedia', 'contactBgMedia'])->first() ?? new SiteSetting([
            'primary_accent' => '#38BDF8',
            'accent_preset' => 'electric-blue',
            'background_color' => '#090B0E',
            'typography' => 'Manrope',
            'default_theme' => 'dark',
            'website_status' => 'online',
        ]);

        if ($siteSettings->website_status === 'maintenance' && ! $isPreview && ! auth()->check()) {
            return response()->view('portfolio.maintenance', compact('siteSettings'), 503);
        }

        $profile = Profile::with('photo')->first() ?? new Profile([
            'full_name' => 'Ahmad Azky Muzaki',
            'display_name' => 'Ahmad Azky Muzaki',
            'monogram' => 'AZ',
            'professional_title' => 'Founder & CEO of MediaTech Digital',
            'personal_headline' => 'Building Technology.',
            'headline_second_line' => 'Creating',
            'headline_accent' => 'Possibilities.',
            'short_bio' => '',
            'location' => 'Indonesia',
        ]);

        $journeysQuery = Journey::orderBy('display_order')->orderBy('id');
        if (! $isPreview) {
            $journeysQuery->published();
        }
        $journeys = $journeysQuery->get();

        $projectsQuery = Project::with(['featuredMedia', 'galleryImages.media'])
            ->orderBy('display_order')
            ->orderBy('id');
        if (! $isPreview) {
            $projectsQuery->published();
        }
        $projects = $projectsQuery->get();

        $skillCategories = SkillCategory::where('is_visible', true)
            ->with(['skills' => function ($q) {
                $q->where('is_visible', true)->with('iconMedia')->orderBy('display_order');
            }])
            ->orderBy('display_order')
            ->get()
            ->filter(fn ($cat) => $cat->skills->isNotEmpty());

        $sections = ContentSection::orderBy('display_order')->get()->keyBy('section_key');

        // Beyond Technology self-updatable gallery pulls latest uploaded gallery/library media
        // Section backgrounds and project images stay out of the gallery
        $beyondMedia = Media::where('directory', 'not like', 'media/backdrop/%')
            ->where('directory', 'not like', 'media/projects/%')
            ->whereNotIn('id', Project::withTrashed()->whereNotNull('featured_media_id')->select('featured_media_id'))
            ->whereNotIn('id', ProjectImage::whereNotNull('media_id')->select('media_id'))
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        // Only display social links that have a non-empty URL & active status
        $socialLinks = SocialLink::filledAndActive()->orderBy('display_order')->get();

        $seo = SeoSetting::with('ogMedia')->where('page_key', 'global')->first();

        return view('portfolio.index', compact(
            'isPreview',
            'siteSettings',
            'profile',
            'journeys',
            'projects',
            'skillCategories',
            'sections',
            'beyondMedia',
            'socialLinks',
            'seo'
        ));
    }

    private function renderProjectDetail(Project $project, bool $isPreview)
    {
        $siteSettings = SiteSetting::with(['logoMedia', 'faviconMedia'])->first() ?? new SiteSetting();
        $profile = Profile::with('photo')->first() ?? new Profile(['full_name' => 'Ahmad Azky Muzaki', 'monogram' => 'AZ']);
        $seo = SeoSetting::with('ogMedia')->where('page_key', 'projects')->first()
            ?? SeoSetting::with('ogMedia')->where('page_key', 'global')->first();

        return view('portfolio.project-show', compact('project', 'isPreview', 'siteSettings', 'profile', 'seo'));
    }
}
