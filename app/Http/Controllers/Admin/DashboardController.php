<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContentSection;
use App\Models\Journey;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Support\Facades\URL;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();
        $publishedProjects = Project::where('is_published', true)->count();
        $draftProjects = Project::where('is_published', false)->count();
        $totalJourneys = Journey::count();
        $totalSkills = Skill::count();
        $totalMedia = Media::count();
        $siteSettings = SiteSetting::first();
        $websiteStatus = $siteSettings ? $siteSettings->website_status : 'online';

        $timestamps = collect([
            optional(Profile::latest('updated_at')->first())->updated_at,
            optional(Project::latest('updated_at')->first())->updated_at,
            optional(Journey::latest('updated_at')->first())->updated_at,
            optional(Skill::latest('updated_at')->first())->updated_at,
            optional(ContentSection::latest('updated_at')->first())->updated_at,
            optional(SiteSetting::latest('updated_at')->first())->updated_at,
        ])->filter();

        $lastUpdate = $timestamps->max();

        $recentProjects = Project::with('featuredMedia')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $signedPreviewUrl = URL::temporarySignedRoute(
            'portfolio.preview',
            now()->addMinutes(60)
        );

        return view('admin.dashboard', compact(
            'totalProjects',
            'publishedProjects',
            'draftProjects',
            'totalJourneys',
            'totalSkills',
            'totalMedia',
            'websiteStatus',
            'lastUpdate',
            'recentProjects',
            'recentActivities',
            'signedPreviewUrl'
        ));
    }
}
