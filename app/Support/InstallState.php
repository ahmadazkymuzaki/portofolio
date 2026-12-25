<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class InstallState
{
    public static function lockFilePath(): string
    {
        return storage_path('installed.lock');
    }

    /**
     * Determine whether the application has completed its one-time installation.
     * Uses a double lock: storage/installed.lock OR an already populated users table in DB.
     */
    public static function isInstalled(): bool
    {
        if (app()->runningUnitTests() && ! config('app.test_installer_flow', false)) {
            return true;
        }

        if (File::exists(self::lockFilePath())) {
            return true;
        }

        // Secondary safety check: if DB is already configured and has an admin user, auto-write lock file
        try {
            $dbName = config('database.connections.mysql.database');
            if (! empty($dbName) && $dbName !== 'laravel') {
                DB::connection()->getPdo();
                if (Schema::hasTable('users') && DB::table('users')->where('role', 'admin')->exists()) {
                    self::writeLockFile('auto-detected-existing-database');
                    return true;
                }
            }
        } catch (\Throwable $e) {
            // Database not reachable or not migrated yet; installation wizard is needed.
        }

        return false;
    }

    public static function writeLockFile(string $installedBy = 'web-installer'): void
    {
        $payload = [
            'installed' => true,
            'installed_at' => now()->toIso8601String(),
            'installed_by' => $installedBy,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];

        File::put(self::lockFilePath(), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
