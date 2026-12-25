<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AppearanceController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentSectionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JourneyController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| One-Time First-Deploy Installer Routes (Auto-locks to 404 after install)
|--------------------------------------------------------------------------
*/
Route::get('/install', [InstallController::class, 'index'])->name('install.index');
Route::post('/install', [InstallController::class, 'store'])->name('install.store');

/*
|--------------------------------------------------------------------------
| Public Portfolio & Dynamic SEO Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/media-file/{path}', [PortfolioController::class, 'mediaFile'])
    ->where('path', '.*')
    ->name('portfolio.media.file');
Route::get('/projects/{project}', [PortfolioController::class, 'showProject'])->name('portfolio.project.show');

// Signed expiring preview routes for unpublished drafts
Route::get('/preview', [PortfolioController::class, 'preview'])->name('portfolio.preview');
Route::get('/preview/projects/{project}', [PortfolioController::class, 'previewProject'])->name('portfolio.project.preview');

Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('portfolio.sitemap');
Route::get('/robots.txt', [PortfolioController::class, 'robots'])->name('portfolio.robots');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes (/admin/login)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Protected Admin CMS Dashboard Routes (/admin/*)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth', 'admin'])->group(function () {
        // 1. Overview
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // 2. Profile Management
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // 3. Journey Management
        Route::get('/journeys', [JourneyController::class, 'index'])->name('journeys.index');
        Route::post('/journeys', [JourneyController::class, 'store'])->name('journeys.store');
        Route::post('/journeys/reorder', [JourneyController::class, 'reorder'])->name('journeys.reorder');
        Route::get('/journeys/{journey}/edit', [JourneyController::class, 'edit'])->name('journeys.edit');
        Route::put('/journeys/{journey}', [JourneyController::class, 'update'])->name('journeys.update');
        Route::patch('/journeys/{journey}/toggle', [JourneyController::class, 'toggleStatus'])->name('journeys.toggle');
        Route::delete('/journeys/{journey}', [JourneyController::class, 'destroy'])->name('journeys.destroy');

        // 4. Project Management
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::post('/projects/reorder', [ProjectController::class, 'reorder'])->name('projects.reorder');
        Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::patch('/projects/{project}/toggle-publish', [ProjectController::class, 'togglePublish'])->name('projects.toggle');
        Route::delete('/projects/{project}/gallery/{projectImage}', [ProjectController::class, 'destroyGalleryImage'])->name('projects.gallery.destroy');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        // 5. Skills & Technologies
        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills/categories', [SkillController::class, 'storeCategory'])->name('skills.categories.store');
        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::patch('/skills/{skill}/toggle', [SkillController::class, 'toggleVisibility'])->name('skills.toggle');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

        // 6. Media Library
        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{medium}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{medium}', [MediaController::class, 'destroy'])->name('media.destroy');

        // 7. Content Page Management
        Route::get('/content', [ContentSectionController::class, 'index'])->name('content.index');
        Route::get('/content/{contentSection}/edit', [ContentSectionController::class, 'edit'])->name('content.edit');
        Route::put('/content/{contentSection}', [ContentSectionController::class, 'update'])->name('content.update');

        // 8. Social Media & Contact
        Route::get('/social', [SocialLinkController::class, 'index'])->name('social.index');
        Route::post('/social', [SocialLinkController::class, 'store'])->name('social.store');
        Route::put('/social/{socialLink}', [SocialLinkController::class, 'update'])->name('social.update');
        Route::delete('/social/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social.destroy');

        // 9. SEO Settings
        Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::put('/seo/{pageKey}', [SeoController::class, 'update'])->name('seo.update');

        // 10. Appearance Management
        Route::get('/appearance', [AppearanceController::class, 'edit'])->name('appearance.edit');
        Route::put('/appearance', [AppearanceController::class, 'update'])->name('appearance.update');

        // 11. Account & Security
        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

        // 12. System Settings (Backup & Maintenance)
        Route::get('/system', [SystemController::class, 'index'])->name('system.index');
        Route::post('/system/backups', [SystemController::class, 'createBackup'])->name('system.backups.create');
        Route::get('/system/backups/{filename}', [SystemController::class, 'downloadBackup'])->name('system.backups.download');
        Route::delete('/system/backups/{filename}', [SystemController::class, 'destroyBackup'])->name('system.backups.destroy');
        Route::post('/system/clear-cache', [SystemController::class, 'clearCache'])->name('system.cache.clear');
    });
});
