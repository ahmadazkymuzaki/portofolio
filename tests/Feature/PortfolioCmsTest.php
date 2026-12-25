<?php

namespace Tests\Feature;

use App\Models\ContentSection;
use App\Models\Journey;
use App\Models\Media;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PortfolioCmsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::firstOrFail();
    }

    public function test_public_portfolio_renders_dynamic_seeded_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Ahmad Azky Muzaki');
        $response->assertSee('Building Technology.');
        $response->assertSee('MediaTech Billing');
        $response->assertSee('SMKN Jateng Purbalingga');
    }

    public function test_admin_routes_require_authentication(): void
    {
        $protectedRoutes = [
            '/admin',
            '/admin/profile',
            '/admin/journeys',
            '/admin/projects',
            '/admin/skills',
            '/admin/media',
            '/admin/content',
            '/admin/social',
            '/admin/seo',
            '/admin/appearance',
            '/admin/account',
            '/admin/system',
            '/admin/system/backups/test.sql',
        ];

        foreach ($protectedRoutes as $uri) {
            $this->get($uri)->assertRedirect('/admin/login');
        }
    }

    public function test_admin_can_login_and_logout(): void
    {
        $loginRes = $this->post('/admin/login', [
            'email' => $this->admin->email,
            'password' => 'AzkyAdmin#2026',
        ]);

        $loginRes->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);

        $logoutRes = $this->post('/admin/logout');
        $logoutRes->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_draft_projects_are_hidden_from_public_but_visible_via_signed_preview(): void
    {
        $draftProject = Project::create([
            'title' => 'Internal Optical NMS Draft',
            'slug' => 'internal-optical-nms-draft',
            'short_description' => 'Unpublished network automation prototype.',
            'diagram_type' => 'monitoring',
            'project_status' => 'Planning',
            'is_published' => false,
            'is_featured' => false,
            'display_order' => 99,
        ]);

        // Public home must NOT show draft
        $this->get('/')->assertStatus(200)->assertDontSee('Internal Optical NMS Draft');

        // Public project detail must 404 for draft
        $this->get('/projects/' . $draftProject->slug)->assertStatus(404);

        // Unsigned preview URL must return 403
        $this->get('/preview')->assertStatus(403);

        // Valid signed preview URL must return 200 and display the draft
        $signedHome = URL::temporarySignedRoute('portfolio.preview', now()->addMinutes(30));
        $this->get($signedHome)->assertStatus(200)->assertSee('Internal Optical NMS Draft');

        $signedProj = URL::temporarySignedRoute('portfolio.project.preview', now()->addMinutes(30), ['project' => $draftProject->slug]);
        $this->get($signedProj)->assertStatus(200)->assertSee('Internal Optical NMS Draft');
    }

    public function test_crud_operations_and_xss_sanitization_work(): void
    {
        $this->actingAs($this->admin);

        // 1. Update Profile
        $this->put('/admin/profile', [
            'full_name' => 'Ahmad Azky Muzaki',
            'display_name' => 'Ahmad Azky Muzaki',
            'monogram' => 'AZ',
            'professional_title' => 'Founder & CEO of MediaTech Digital',
            'personal_headline' => 'Building Technology.',
            'headline_second_line' => 'Creating',
            'headline_accent' => 'Possibilities.',
            'short_bio' => 'Updated founder short biography.',
            'location' => 'Tangerang Selatan, Indonesia',
        ])->assertRedirect('/admin/profile');

        $this->get('/')->assertSee('Tangerang Selatan, Indonesia');

        // 2. Create Journey
        $this->post('/admin/journeys', [
            'year_range' => '2026',
            'title' => 'Regional Fiber Expansion',
            'description' => 'Expanding network automation tools.',
            'category' => 'Business',
            'status' => 'published',
        ])->assertRedirect('/admin/journeys');

        $this->assertTrue(Journey::where('title', 'Regional Fiber Expansion')->exists());

        // 3. Create Skill
        $cat = SkillCategory::firstOrFail();
        $this->post('/admin/skills', [
            'skill_category_id' => $cat->id,
            'name' => 'WireGuard',
            'icon_code' => 'WG',
            'proficiency_label' => 'Networking',
            'is_visible' => 1,
        ])->assertRedirect('/admin/skills');

        $this->get('/')->assertSee('WireGuard');

        // 4. Content Section Sanitizer strips malicious <script> XSS
        $about = ContentSection::where('section_key', 'about')->firstOrFail();
        $this->put("/admin/content/{$about->id}", [
            'section_label' => '01 / ABOUT ME',
            'heading' => 'More Than Just a Developer.',
            'description' => '<p>Safe biography paragraph.</p><script>alert("xss")</script>',
            'display_order' => 1,
            'is_visible' => 1,
        ])->assertRedirect('/admin/content');

        $about->refresh();
        $this->assertStringNotContainsString('<script>', (string) $about->description);
        $this->assertStringContainsString('<p>Safe biography paragraph.</p>', (string) $about->description);

        // 5. Social Link visibility rule (only filled URLs show on public frontend)
        $github = SocialLink::where('platform', 'GitHub')->firstOrFail();
        $this->put("/admin/social/{$github->id}", [
            'platform' => 'GitHub',
            'label' => 'GitHub Repositories',
            'display_value' => 'github.com/azkymuzaki',
            'url' => 'https://github.com/azkymuzaki',
            'display_order' => 2,
            'is_active' => 1,
        ])->assertRedirect('/admin/social');

        $this->get('/')->assertSee('https://github.com/azkymuzaki');
    }

    public function test_uploaded_photo_gets_smaller_copies_that_are_served_and_cleaned_up(): void
    {
        if (! \App\Services\ImageVariantService::isAvailable()) {
            $this->markTestSkipped('GD with WebP support is not enabled.');
        }

        Storage::fake('public');
        $this->actingAs($this->admin);

        $this->post('/admin/media', [
            'files' => [UploadedFile::fake()->image('forest.jpg', 1200, 1600)],
        ])->assertRedirect('/admin/media');

        $media = Media::firstOrFail();
        $disk = Storage::disk('public');
        $disk->assertExists([$media->path, $media->variantPath(480), $media->variantPath(960)]);
        $disk->assertMissing($media->variantPath(1600));
        $this->assertSame([480, 640], array_slice(getimagesize($disk->path($media->variantPath(480))), 0, 2));

        $this->get('/')->assertSee(basename($media->variantPath(480)) . ' 480w', false);

        $disk->delete($media->variantPath(480));
        $this->artisan('media:optimize')->assertExitCode(0);
        $disk->assertExists($media->variantPath(480));

        $this->delete("/admin/media/{$media->id}", ['force' => 1]);
        $this->assertSame([], $disk->allFiles());
    }

    public function test_beyond_gallery_leaves_out_project_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $this->post('/admin/media', ['files' => [
            UploadedFile::fake()->image('hutan.jpg', 600, 400),
            UploadedFile::fake()->image('tangkapan-layar.jpg', 600, 300),
        ]])->assertRedirect('/admin/media');
        $this->assertSame(2, substr_count($this->get('/')->getContent(), 'class="gallery-item"'));

        $screenshot = Media::where('original_name', 'tangkapan-layar.jpg')->firstOrFail();
        Project::published()->firstOrFail()->update(['featured_media_id' => $screenshot->id]);

        $page = $this->get('/')->assertSee('data-lightbox-title="hutan"', false);
        $page->assertDontSee('data-lightbox-title="tangkapan-layar"', false);
        $page->assertSee('data-parallax-frame="screenshot"', false);
    }

    public function test_section_background_photos_are_managed_from_appearance_settings(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $base = [
            'primary_accent' => '#38BDF8',
            'accent_preset' => 'electric-blue',
            'background_color' => '#090B0E',
            'typography' => 'Manrope',
            'default_theme' => 'dark',
            'website_status' => 'online',
        ];

        $this->get('/')->assertDontSee('section-photo', false);

        $this->put('/admin/appearance', $base + [
            'hero_bg_upload' => UploadedFile::fake()->image('gunung.jpg', 1200, 800),
            'hero_bg_dim' => 50,
            'hero_bg_position' => 'top',
        ])->assertRedirect('/admin/appearance')->assertSessionHasNoErrors();

        $photo = Media::firstOrFail();
        $page = $this->get('/')->assertStatus(200);
        $page->assertSee('--photo-dim: 0.5; --photo-position: top;', false);
        $this->assertSame(1, substr_count($page->getContent(), 'class="section-photo"'));
        $page->assertDontSee('class="gallery-item"', false);

        // The admin form keeps the photo selected, and the same photo can be reused elsewhere.
        $this->get('/admin/appearance')->assertStatus(200)->assertSee('gunung.jpg');
        $this->put('/admin/appearance', $base + ['hero_bg_media_id' => $photo->id, 'contact_bg_media_id' => $photo->id])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, substr_count($this->get('/')->getContent(), 'class="section-photo"'));

        $this->delete("/admin/media/{$photo->id}")->assertSessionHasErrors('media_in_use');

        $this->put('/admin/appearance', $base + ['hero_bg_media_id' => '', 'contact_bg_media_id' => ''])
            ->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('section-photo', false);

        $this->put('/admin/appearance', $base + [
            'hero_bg_upload' => UploadedFile::fake()->create('catatan.pdf', 10, 'application/pdf'),
            'hero_bg_dim' => 5,
        ])->assertSessionHasErrors(['hero_bg_upload', 'hero_bg_dim']);
    }

    public function test_media_upload_svg_sanitization_and_reference_deletion_guard(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $svgWithScript = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><script>alert(1)</script><rect width="100" height="100" fill="#38bdf8" onclick="evil()"/></svg>';
        $file = UploadedFile::fake()->createWithContent('architecture.svg', $svgWithScript);

        $this->post('/admin/media', [
            'files' => [$file],
            'alt_text' => 'Clean SVG Diagram',
        ])->assertRedirect('/admin/media');

        $media = Media::firstOrFail();
        $storedContent = Storage::disk('public')->get($media->path);
        $this->assertStringNotContainsString('<script>', $storedContent);
        $this->assertStringNotContainsString('onclick', $storedContent);

        // Verify 20MB limit enforcement: > 4MB (5.2 MB SVG) succeeds, > 20MB (21.5 MB) is rejected
        $largeSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><!-- ' . str_repeat('A', 5300000) . ' --><rect width="100" height="100" fill="#38bdf8"/></svg>';
        $largeValidFile = UploadedFile::fake()->createWithContent('large-5mb-diagram.svg', $largeSvg);
        $this->post('/admin/media', [
            'files' => [$largeValidFile],
        ])->assertRedirect('/admin/media')->assertSessionHasNoErrors();

        $tooLargeFile = UploadedFile::fake()->create('oversized-raw.jpg', 21500, 'image/jpeg');

        $this->post('/admin/media', [
            'files' => [$tooLargeFile],
        ])->assertSessionHasErrors('files.0');

        // Attach to Profile and verify deletion guard blocks unconfirmed deletion
        Profile::firstOrFail()->update(['profile_media_id' => $media->id]);

        $this->delete("/admin/media/{$media->id}")
            ->assertRedirect('/admin/media')
            ->assertSessionHasErrors('media_in_use');

        $this->assertDatabaseHas('media', ['id' => $media->id]);

        // Force delete succeeds when explicitly confirmed
        $this->delete("/admin/media/{$media->id}", ['force' => 1])
            ->assertRedirect('/admin/media');

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_seo_endpoints_and_protected_database_backup(): void
    {
        $this->get('/sitemap.xml')->assertStatus(200)->assertSee('mediatech-billing');
        $this->get('/robots.txt')->assertStatus(200)->assertSee('Disallow: /admin');

        $this->actingAs($this->admin);
        $this->post('/admin/system/backups')->assertRedirect('/admin/system');
    }
}
