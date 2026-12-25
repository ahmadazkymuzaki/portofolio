<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SystemController extends Controller
{
    public function index()
    {
        $dbHealthy = false;
        $dbName = config('database.connections.mysql.database');
        try {
            DB::connection()->getPdo();
            $dbHealthy = true;
        } catch (\Throwable $e) {
            $dbHealthy = false;
        }

        $storageLinkExists = file_exists(public_path('storage'));
        $storageWritable = is_writable(storage_path('app/public'));
        $cacheWritable = is_writable(base_path('bootstrap/cache'));

        $mediaBytes = (int) Media::sum('size_bytes');
        $mediaCount = Media::count();

        $backupDir = storage_path('app/backups');
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $backups = collect(File::files($backupDir))
            ->filter(fn ($f) => strtolower($f->getExtension()) === 'sql')
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => $this->formatBytes($f->getSize()),
                'size_bytes' => $f->getSize(),
                'modified' => date('Y-m-d H:i:s', $f->getMTime()),
            ])
            ->values();

        $backupTotalBytes = $backups->sum('size_bytes');

        $health = [
            'database' => $dbHealthy,
            'database_name' => $dbName,
            'storage_link' => $storageLinkExists,
            'storage_writable' => $storageWritable,
            'cache_writable' => $cacheWritable,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'media_usage' => $this->formatBytes($mediaBytes),
            'media_count' => $mediaCount,
            'backup_usage' => $this->formatBytes($backupTotalBytes),
        ];

        return view('admin.system.index', compact('health', 'backups'));
    }

    public function createBackup()
    {
        $backupDir = storage_path('app/backups');
        if (! File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $filename = 'portfolio-backup-' . date('Y-m-d-His') . '.sql';
        $fullPath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();

        $sql = "-- Ahmad Azky Muzaki Portfolio CMS Database Backup\n";
        $sql .= "-- Database: `{$dbName}` | Generated: " . now()->toDateTimeString() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tables = DB::select('SHOW TABLES');
        foreach ($tables as $tableObj) {
            $tableArr = (array) $tableObj;
            $table = reset($tableArr);

            $createRow = (array) DB::selectOne("SHOW CREATE TABLE `{$table}`");
            $createSql = $createRow['Create Table'] ?? ($createRow['Create View'] ?? null);
            if (! $createSql) {
                continue;
            }

            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $sql .= $createSql . ";\n\n";

            $rows = DB::table($table)->get();
            foreach ($rows as $row) {
                $rowArr = (array) $row;
                $cols = array_map(fn ($c) => "`{$c}`", array_keys($rowArr));
                $vals = array_map(function ($v) use ($pdo) {
                    if ($v === null) {
                        return 'NULL';
                    }
                    return $pdo->quote((string) $v);
                }, array_values($rowArr));

                $sql .= "INSERT INTO `{$table}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        File::put($fullPath, $sql);

        ActivityLog::record('backup_created', 'System Settings', "Created database backup: {$filename}");

        return redirect()->route('admin.system.index')
            ->with('success', "Database backup '{$filename}' created in protected storage.");
    }

    public function downloadBackup(string $filename)
    {
        $safeName = basename($filename);
        $fullPath = storage_path('app/backups/' . $safeName);

        if (! File::exists($fullPath) || strtolower(pathinfo($safeName, PATHINFO_EXTENSION)) !== 'sql') {
            abort(404, 'Backup file not found.');
        }

        ActivityLog::record('backup_downloaded', 'System Settings', "Downloaded database backup: {$safeName}");

        return response()->download($fullPath, $safeName, [
            'Content-Type' => 'application/sql',
        ]);
    }

    public function destroyBackup(string $filename)
    {
        $safeName = basename($filename);
        $fullPath = storage_path('app/backups/' . $safeName);

        if (File::exists($fullPath) && strtolower(pathinfo($safeName, PATHINFO_EXTENSION)) === 'sql') {
            File::delete($fullPath);
            ActivityLog::record('backup_deleted', 'System Settings', "Deleted database backup: {$safeName}");
        }

        return redirect()->route('admin.system.index')
            ->with('success', "Backup '{$safeName}' removed.");
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        ActivityLog::record('cache_cleared', 'System Settings', 'Cleared application, view, route, and config caches.');

        return redirect()->route('admin.system.index')
            ->with('success', 'Application caches cleared.');
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
