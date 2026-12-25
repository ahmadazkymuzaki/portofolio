<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\InstallState;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use PDO;

class InstallController extends Controller
{
    public function index(Request $request)
    {
        if (InstallState::isInstalled()) {
            abort(404);
        }

        $checks = $this->runEnvironmentChecks();
        $allPassed = collect($checks['requirements'])->every(fn ($item) => $item['ok']);

        $detectedUrl = rtrim($request->getSchemeAndHttpHost(), '/');

        return view('install.index', compact('checks', 'allPassed', 'detectedUrl'));
    }

    public function store(Request $request)
    {
        if (InstallState::isInstalled()) {
            abort(404);
        }

        $checks = $this->runEnvironmentChecks();
        $allPassed = collect($checks['requirements'])->every(fn ($item) => $item['ok']);
        if (! $allPassed) {
            return back()->withErrors([
                'env' => 'Server requirements are not yet satisfied. Fix the highlighted red items before installing.',
            ])->withInput();
        }

        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_url' => ['required', 'url', 'max:220'],
            'app_env' => ['required', 'in:production,local'],
            'db_host' => ['required', 'string', 'max:120'],
            'db_port' => ['required', 'numeric', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'db_username' => ['required', 'string', 'max:120'],
            'db_password' => ['nullable', 'string', 'max:200'],
            'admin_name' => ['required', 'string', 'max:120'],
            'admin_email' => ['required', 'email', 'max:180'],
            'admin_password' => ['required', 'confirmed', Password::min(8)],
            'seed_portfolio' => ['nullable', 'boolean'],
        ]);

        // 1. Live MySQL connection test via PDO before modifying .env
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $validated['db_host'],
                (int) $validated['db_port'],
                $validated['db_database']
            );
            $pdo = new PDO(
                $dsn,
                $validated['db_username'],
                (string) ($validated['db_password'] ?? ''),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
            );
            unset($pdo);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'db_database' => 'Cannot connect to MySQL database: ' . $e->getMessage() . ' (Make sure the database and user are created in aaPanel > Databases).',
            ])->withInput($request->except(['db_password', 'admin_password', 'admin_password_confirmation']));
        }

        // 2. Write .env configuration safely
        $appKey = config('app.key');
        if (empty($appKey)) {
            $appKey = 'base64:' . base64_encode(random_bytes(32));
        }

        $isProd = $validated['app_env'] === 'production';

        $this->updateEnvFile([
            'APP_NAME' => $validated['app_name'],
            'APP_ENV' => $validated['app_env'],
            'APP_KEY' => $appKey,
            'APP_DEBUG' => $isProd ? 'false' : 'true',
            'APP_URL' => rtrim($validated['app_url'], '/'),
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $validated['db_host'],
            'DB_PORT' => (string) $validated['db_port'],
            'DB_DATABASE' => $validated['db_database'],
            'DB_USERNAME' => $validated['db_username'],
            'DB_PASSWORD' => (string) ($validated['db_password'] ?? ''),
            'FILESYSTEM_DISK' => 'public',
        ]);

        // 3. Apply runtime config and run migrations
        config([
            'app.name' => $validated['app_name'],
            'app.env' => $validated['app_env'],
            'app.debug' => ! $isProd,
            'app.url' => rtrim($validated['app_url'], '/'),
            'app.key' => $appKey,
            'database.default' => 'mysql',
            'database.connections.mysql.host' => $validated['db_host'],
            'database.connections.mysql.port' => (string) $validated['db_port'],
            'database.connections.mysql.database' => $validated['db_database'],
            'database.connections.mysql.username' => $validated['db_username'],
            'database.connections.mysql.password' => (string) ($validated['db_password'] ?? ''),
        ]);
        DB::purge('mysql');
        DB::reconnect('mysql');

        try {
            Artisan::call('migrate', ['--force' => true]);

            if ($request->boolean('seed_portfolio', true)) {
                app(DatabaseSeeder::class)->run();
            } else {
                SiteSetting::firstOrCreate(['id' => 1]);
                Profile::firstOrCreate(
                    ['id' => 1],
                    [
                        'full_name' => $validated['admin_name'],
                        'display_name' => $validated['admin_name'],
                        'monogram' => 'AZ',
                        'professional_title' => 'Founder & CEO of MediaTech Digital',
                        'personal_headline' => 'Building Technology.',
                        'headline_second_line' => 'Creating',
                        'headline_accent' => 'Possibilities.',
                        'short_bio' => 'Personal branding platform.',
                        'location' => 'Indonesia',
                    ]
                );
            }

            // Replace any default seeded user with the exact administrator created in the installer
            User::query()->delete();
            $admin = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'admin',
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            Profile::query()->first()?->update([
                'email' => $validated['admin_email'],
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors([
                'install' => 'Database migration failed: ' . $e->getMessage(),
            ])->withInput($request->except(['db_password', 'admin_password', 'admin_password_confirmation']));
        }

        // 4. Attempt storage symlink safely (aaPanel disables PHP symlink() by default, so catch gracefully)
        if (! file_exists(public_path('storage'))) {
            try {
                if (function_exists('symlink')) {
                    Artisan::call('storage:link');
                }
            } catch (\Throwable $e) {
                // Fallback route /media-file/{path} automatically serves uploaded files if symlink is disabled.
            }
        }

        // 5. Write permanent installation lock file & record audit log
        InstallState::writeLockFile('one-time-web-installer');

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'first_deploy_installed',
            'module' => 'System Installer',
            'subject_type' => User::class,
            'subject_id' => $admin->id,
            'description' => "Completed one-time first-deploy installation and locked /install endpoint.",
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
        ]);

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Installation complete. The /install wizard is now permanently locked.');
    }

    private function runEnvironmentChecks(): array
    {
        $envPath = base_path('.env');
        $envWritable = File::exists($envPath) ? is_writable($envPath) : is_writable(base_path());

        $requirements = [
            ['label' => 'PHP Version >= 8.0.2 (Current: ' . PHP_VERSION . ')', 'ok' => version_compare(PHP_VERSION, '8.0.2', '>=')],
            ['label' => 'PDO MySQL Extension (pdo_mysql)', 'ok' => extension_loaded('pdo_mysql')],
            ['label' => 'OpenSSL & Mbstring Extensions', 'ok' => extension_loaded('openssl') && extension_loaded('mbstring')],
            ['label' => 'Fileinfo & XML Extensions', 'ok' => extension_loaded('fileinfo') && extension_loaded('xml')],
            ['label' => 'Writable: storage/ & storage/app/public/', 'ok' => is_writable(storage_path()) && is_writable(storage_path('app'))],
            ['label' => 'Writable: bootstrap/cache/', 'ok' => is_writable(base_path('bootstrap/cache'))],
            ['label' => 'Writable: .env configuration file', 'ok' => $envWritable],
        ];

        $advisories = [
            [
                'label' => 'Storage Symlink / Media Delivery',
                'status' => file_exists(public_path('storage'))
                    ? 'Active (public/storage linked)'
                    : (function_exists('symlink') ? 'Ready to link' : 'PHP symlink() disabled in aaPanel (Built-in Laravel media fallback route active)'),
            ],
            [
                'label' => 'GD / Exif Raster Inspection',
                'status' => function_exists('getimagesize') ? 'Available' : 'Limited',
            ],
        ];

        return compact('requirements', 'advisories');
    }

    private function updateEnvFile(array $values): void
    {
        $envPath = base_path('.env');
        if (! File::exists($envPath)) {
            if (File::exists(base_path('.env.example'))) {
                File::copy(base_path('.env.example'), $envPath);
            } else {
                File::put($envPath, '');
            }
        }

        $content = File::get($envPath);

        foreach ($values as $key => $val) {
            $formatted = $this->formatEnvValue($val);
            $pattern = "/^{$key}=.*$/m";
            if (preg_match($pattern, $content)) {
                $content = preg_replace_callback($pattern, fn () => "{$key}={$formatted}", $content);
            } else {
                $content = rtrim($content) . "\n{$key}={$formatted}\n";
            }
        }

        File::put($envPath, $content);
    }

    private function formatEnvValue(string $value): string
    {
        if ($value === '') {
            return '';
        }
        if (preg_match('/[\s#"\'=$]/', $value)) {
            return '"' . addcslashes($value, '"\\') . '"';
        }
        return $value;
    }
}
