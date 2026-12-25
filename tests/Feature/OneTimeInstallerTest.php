<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\InstallState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class OneTimeInstallerTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        config(['app.test_installer_flow' => false]);
        if (File::exists(InstallState::lockFilePath())) {
            File::delete(InstallState::lockFilePath());
        }
        parent::tearDown();
    }

    public function test_uninstalled_app_redirects_to_install_wizard_once(): void
    {
        if (File::exists(InstallState::lockFilePath())) {
            File::delete(InstallState::lockFilePath());
        }
        User::query()->delete();

        config([
            'app.test_installer_flow' => true,
            'database.connections.mysql.database' => 'laravel',
        ]);

        // Visiting home before installation redirects to /install
        $this->get('/')->assertRedirect('/install');

        // /install wizard loads cleanly with diagnostics
        $this->get('/install')
            ->assertStatus(200)
            ->assertSee('One-Time First-Deploy Installer');
    }

    public function test_locked_app_permanently_returns_404_on_install_routes(): void
    {
        config(['app.test_installer_flow' => true]);
        InstallState::writeLockFile('phpunit-test');

        $this->get('/install')->assertStatus(404);
        $this->post('/install', [])->assertStatus(404);
    }
}
