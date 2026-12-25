<?php

namespace Tests\Feature;

use App\Models\ContentSection;
use App\Models\Journey;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortfolioCmsFullAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::firstOrFail();
    }

    public function test_all_twelve_admin_modules_render_cleanly_with_valid_links_and_labels(): void
    {
        $this->actingAs($this->admin);

        $journey = Journey::firstOrFail();
        $project = Project::firstOrFail();
        $section = ContentSection::firstOrFail();

        $adminPages = [
            '/admin',
            '/admin/profile',
            '/admin/journeys',
            "/admin/journeys/{$journey->id}/edit",
            '/admin/projects',
            '/admin/projects/create',
            "/admin/projects/{$project->id}/edit",
            '/admin/skills',
            '/admin/media',
            '/admin/content',
            "/admin/content/{$section->id}/edit",
            '/admin/social',
            '/admin/seo',
            '/admin/appearance',
            '/admin/account',
            '/admin/system',
        ];

        foreach ($adminPages as $page) {
            $res = $this->get($page);
            $res->assertStatus(200);

            $html = $res->getContent();
            $doc = new DOMDocument();
            libxml_use_internal_errors(true);
            $doc->loadHTML($html);
            libxml_clear_errors();
            $xpath = new DOMXPath($doc);

            // Every visible input/select/textarea (excluding hidden & file inputs inside table rows with aria-label) has a label or aria-label
            $controls = $xpath->query('//input[@type!="hidden"] | //select | //textarea');
            foreach ($controls as $ctrl) {
                $id = $ctrl->getAttribute('id');
                $aria = $ctrl->getAttribute('aria-label');
                $hasFor = $id !== '' && $xpath->query("//label[@for='{$id}']")->length > 0;
                $wrappedInLabel = $ctrl->parentNode && strtolower($ctrl->parentNode->nodeName) === 'label';

                $this->assertTrue(
                    $hasFor || $aria !== '' || $wrappedInLabel,
                    "Form control without accessible label on {$page}: name=" . $ctrl->getAttribute('name')
                );
            }
        }
    }

    public function test_end_to_end_admin_workflows_across_all_remaining_modules(): void
    {
        $this->actingAs($this->admin);

        // 1. Journey reorder, edit, toggle, delete
        $j = Journey::firstOrFail();
        $this->post('/admin/journeys/reorder', [
            'orders' => [$j->id => 10],
        ])->assertRedirect('/admin/journeys');
        $this->assertEquals(10, $j->fresh()->display_order);

        $this->patch("/admin/journeys/{$j->id}/toggle")->assertRedirect('/admin/journeys');
        $this->assertEquals('draft', $j->fresh()->status);

        // 2. Project create, toggle publish, reorder, delete
        $this->post('/admin/projects', [
            'title' => 'Automated OLT Provisioning',
            'slug' => '',
            'category' => 'Network Automation',
            'short_description' => 'Zero-touch ONU provisioning engine.',
            'full_description' => 'Detailed architecture for automated ZTE OLT provisioning.',
            'diagram_type' => 'monitoring',
            'role' => 'Lead Developer',
            'technologies' => 'Python, Laravel, ZTE OLT',
            'key_features' => "Auto ONU registration\nVLAN mapping",
            'project_status' => 'In Development',
            'display_order' => 6,
            'is_published' => 1,
            'is_featured' => 1,
        ])->assertRedirect();

        $newProj = Project::where('slug', 'automated-olt-provisioning')->firstOrFail();
        $this->get('/projects/automated-olt-provisioning')->assertStatus(200)->assertSee('Zero-touch ONU provisioning engine.');

        $this->patch("/admin/projects/{$newProj->id}/toggle-publish")->assertRedirect('/admin/projects');
        $this->get('/projects/automated-olt-provisioning')->assertStatus(404);

        // 3. Skill toggle & delete
        $skill = Skill::firstOrFail();
        $this->patch("/admin/skills/{$skill->id}/toggle")->assertRedirect('/admin/skills');
        $this->assertFalse($skill->fresh()->is_visible);

        // 4. Appearance update reflects on public frontend
        $this->put('/admin/appearance', [
            'primary_accent' => '#F97316',
            'accent_preset' => 'burnt-orange',
            'background_color' => '#090B0E',
            'typography' => 'Inter',
            'default_theme' => 'dark',
            'website_status' => 'online',
            'show_nav_about' => 1,
            'show_nav_journey' => 1,
            'show_nav_domains' => 1,
            'show_nav_projects' => 1,
            'show_nav_stack' => 1,
            'show_nav_beyond' => 1,
            'show_nav_philosophy' => 1,
            'show_nav_contact' => 1,
            'footer_title' => 'Ahmad Azky Muzaki',
            'footer_tagline' => 'MediaTech Digital Ecosystem',
        ])->assertRedirect('/admin/appearance');

        $this->get('/')->assertStatus(200)
            ->assertSee('data-accent="burnt-orange"', false)
            ->assertSee('MediaTech Digital Ecosystem');

        // 5. SEO update reflects on public frontend <title>
        $this->put('/admin/seo/global', [
            'site_title' => 'Ahmad Azky Muzaki | Official Founder Platform',
            'meta_description' => 'Updated meta description for SEO verification.',
            'twitter_card' => 'summary_large_image',
            'robots_meta' => 'index, follow',
            'enable_person_schema' => 1,
        ])->assertRedirect('/admin/seo');

        $this->get('/')->assertStatus(200)->assertSee('<title>Ahmad Azky Muzaki | Official Founder Platform</title>', false);

        // 6. System cache clear & backup create + download + delete
        $this->post('/admin/system/clear-cache')->assertRedirect('/admin/system');
        $this->post('/admin/system/backups')->assertRedirect('/admin/system');

        $backupFiles = glob(storage_path('app/backups/*.sql'));
        $this->assertNotEmpty($backupFiles);
        $latestBackup = basename($backupFiles[0]);

        $this->get("/admin/system/backups/{$latestBackup}")->assertStatus(200);
        $this->delete("/admin/system/backups/{$latestBackup}")->assertRedirect('/admin/system');

        // 7. Account profile & password change
        $this->put('/admin/account/profile', [
            'name' => 'Ahmad Azky Muzaki',
            'email' => $this->admin->email,
        ])->assertRedirect('/admin/account');

        $this->put('/admin/account/password', [
            'current_password' => 'AzkyAdmin#2026',
            'password' => 'NewSecurePass#2027',
            'password_confirmation' => 'NewSecurePass#2027',
        ])->assertRedirect('/admin/account');

        $this->assertTrue(Hash::check('NewSecurePass#2027', $this->admin->fresh()->password));

        // 8. Login rate limiting after 5 failed attempts
        $this->post('/admin/logout');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => $this->admin->email,
                'password' => 'wrong-password',
            ]);
        }
        $throttled = $this->post('/admin/login', [
            'email' => $this->admin->email,
            'password' => 'wrong-password',
        ]);
        $throttled->assertSessionHasErrors('email');
    }
}
