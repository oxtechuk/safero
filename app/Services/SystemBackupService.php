<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PDO;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

class SystemBackupService
{
    private const BLOCKED_EXTENSIONS = ['php', 'phtml', 'phar', 'sh', 'bat', 'cmd', 'exe', 'cgi'];

    public function getBackupDirectory(): string
    {
        $dir = storage_path('app/backups');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $htaccess = $dir.'/.htaccess';
        if (! file_exists($htaccess) && is_writable($dir)) {
            @file_put_contents($htaccess, "Deny from all\n");
        }

        return $dir;
    }

    /**
     * Create a full or database-only ZIP backup.
     *
     * @return array<string, mixed>
     */
    public function createBackup(string $scope = 'full', string $prefix = 'safero_backup'): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('امتداد ZipArchive غير مفعل على السيرفر.');
        }

        $scope = in_array($scope, ['full', 'db_only'], true) ? $scope : 'full';
        $timestamp = now()->format('Ymd_His');
        $filename = "{$prefix}_{$scope}_{$timestamp}.zip";
        $zipPath = $this->getBackupDirectory().DIRECTORY_SEPARATOR.$filename;

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('تعذر إنشاء ملف النسخة الاحتياطية المضغوط.');
        }

        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $tablesCount = 0;

        try {
            // 1. Database Export
            $sqlDump = $this->exportDatabaseSql($connection->getPdo(), $driver, $tablesCount);
            $zip->addFromString('database/database.sql', $sqlDump);

            if ($driver === 'sqlite') {
                $dbFile = config('database.connections.sqlite.database');
                if ($dbFile && $dbFile !== ':memory:' && file_exists($dbFile)) {
                    $zip->addFile($dbFile, 'database/database.sqlite');
                }
            }

            // 2. Files Export (only for full backup)
            $filesCount = 0;
            if ($scope === 'full') {
                $filesCount += $this->addDirectoryToZip($zip, public_path('uploads'), 'files/uploads');
                $filesCount += $this->addDirectoryToZip($zip, public_path('branding'), 'files/branding');
            }

            // 3. Manifest Metadata
            $manifest = [
                'app' => config('app.name', 'Safero ERP'),
                'scope' => $scope,
                'driver' => $driver,
                'created_at' => now()->toIso8601String(),
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'tables_count' => $tablesCount,
                'files_count' => $filesCount,
            ];

            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        } finally {
            $zip->close();
        }

        return [
            'filename' => $filename,
            'path' => $zipPath,
            'size' => file_exists($zipPath) ? filesize($zipPath) : 0,
            'scope' => $scope,
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * List all stored backups sorted newest first.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function listBackups(): Collection
    {
        $dir = $this->getBackupDirectory();
        $files = glob($dir.DIRECTORY_SEPARATOR.'*.zip') ?: [];

        return collect($files)
            ->map(function (string $path) {
                $filename = basename($path);
                $manifest = null;

                $zip = new ZipArchive;
                if ($zip->open($path) === true) {
                    $raw = $zip->getFromName('manifest.json');
                    if ($raw !== false) {
                        $manifest = json_decode($raw, true);
                    }
                    $zip->close();
                }

                return [
                    'filename' => $filename,
                    'size' => filesize($path) ?: 0,
                    'size_human' => $this->formatBytes(filesize($path) ?: 0),
                    'scope' => $manifest['scope'] ?? (str_contains($filename, '_db_only_') ? 'db_only' : 'full'),
                    'driver' => $manifest['driver'] ?? '-',
                    'tables_count' => $manifest['tables_count'] ?? null,
                    'files_count' => $manifest['files_count'] ?? null,
                    'created_at' => date('Y-m-d H:i:s', filemtime($path) ?: time()),
                    'timestamp' => filemtime($path) ?: 0,
                ];
            })
            ->sortByDesc('timestamp')
            ->values();
    }

    /**
     * Safely resolve a stored backup file path.
     */
    public function getBackupPath(string $filename): ?string
    {
        $safeName = basename($filename);
        if (! str_ends_with(strtolower($safeName), '.zip')) {
            return null;
        }

        $fullPath = $this->getBackupDirectory().DIRECTORY_SEPARATOR.$safeName;

        return file_exists($fullPath) ? $fullPath : null;
    }

    /**
     * Delete a stored backup file.
     */
    public function deleteBackup(string $filename): bool
    {
        $path = $this->getBackupPath($filename);
        if (! $path) {
            return false;
        }

        return @unlink($path);
    }

    /**
     * Restore database and files from a validated backup ZIP archive.
     *
     * @return array<string, mixed>
     */
    public function restoreFromZip(string $zipPath, bool $createSafetyBackup = true): array
    {
        if (! file_exists($zipPath)) {
            throw new RuntimeException('ملف النسخة الاحتياطية غير موجود.');
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('ملف النسخة الاحتياطية تالف أو غير صالح.');
        }

        $manifestRaw = $zip->getFromName('manifest.json');
        $manifest = $manifestRaw !== false ? json_decode($manifestRaw, true) : null;
        $sqlContent = $zip->getFromName('database/database.sql');
        $hasSqliteFile = $zip->locateName('database/database.sqlite') !== false;

        if (! is_array($manifest) || ($sqlContent === false && ! $hasSqliteFile)) {
            $zip->close();
            throw new RuntimeException('ملف النسخة الاحتياطية لا يحتوي على بيانات صالحة (manifest/database).');
        }

        // Security check: prevent zip-slip or executable files inside files/
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = $zip->getNameIndex($i);
            if ($entryName === false) {
                continue;
            }

            if (str_contains($entryName, '..') || str_starts_with($entryName, '/') || str_starts_with($entryName, '\\')) {
                $zip->close();
                throw new RuntimeException('تم رفض الملف لأسباب أمنية (مسار غير صالح).');
            }

            if (str_starts_with($entryName, 'files/') && ! str_ends_with($entryName, '/')) {
                $ext = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
                if (in_array($ext, self::BLOCKED_EXTENSIONS, true)) {
                    $zip->close();
                    throw new RuntimeException("تم رفض الملف لاحتوائه على امتداد غير مسموح به: .{$ext}");
                }
            }
        }

        $safetyBackup = null;
        if ($createSafetyBackup) {
            $safetyBackup = $this->createBackup('full', 'pre_restore');
        }

        $driver = DB::connection()->getDriverName();
        $restoredFiles = 0;

        try {
            // 1. Restore Database
            if ($driver === 'sqlite' && $hasSqliteFile) {
                $dbFile = config('database.connections.sqlite.database');
                if ($dbFile && $dbFile !== ':memory:') {
                    DB::disconnect();
                    $sqliteStream = $zip->getFromName('database/database.sqlite');
                    if ($sqliteStream !== false) {
                        file_put_contents($dbFile, $sqliteStream);
                    }
                    DB::reconnect();
                } elseif ($sqlContent !== false) {
                    $this->executeSqlRestore(DB::connection()->getPdo(), $driver, $sqlContent);
                }
            } elseif ($sqlContent !== false) {
                $this->executeSqlRestore(DB::connection()->getPdo(), $driver, $sqlContent);
            }

            // 2. Restore Files (uploads & branding)
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (! $entryName || str_ends_with($entryName, '/')) {
                    continue;
                }

                $targetPath = null;
                if (str_starts_with($entryName, 'files/uploads/')) {
                    $rel = substr($entryName, strlen('files/uploads/'));
                    $targetPath = public_path('uploads'.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $rel));
                } elseif (str_starts_with($entryName, 'files/branding/')) {
                    $rel = substr($entryName, strlen('files/branding/'));
                    $targetPath = public_path('branding'.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $rel));
                }

                if ($targetPath) {
                    $targetDir = dirname($targetPath);
                    if (! is_dir($targetDir)) {
                        mkdir($targetDir, 0755, true);
                    }
                    $contents = $zip->getFromIndex($i);
                    if ($contents !== false) {
                        file_put_contents($targetPath, $contents);
                        $restoredFiles++;
                    }
                }
            }
        } finally {
            $zip->close();
        }

        Artisan::call('optimize:clear');

        return [
            'scope' => $manifest['scope'] ?? 'full',
            'driver' => $driver,
            'restored_files' => $restoredFiles,
            'safety_backup' => $safetyBackup['filename'] ?? null,
        ];
    }

    private function addDirectoryToZip(ZipArchive $zip, string $sourceDir, string $zipPrefix): int
    {
        if (! is_dir($sourceDir)) {
            return 0;
        }

        $count = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceDir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isDir()) {
                continue;
            }

            $filePath = $file->getRealPath();
            if (! $filePath) {
                continue;
            }

            $relative = ltrim(substr($filePath, strlen($sourceDir)), '\\/');
            $relative = str_replace('\\', '/', $relative);

            $contents = @file_get_contents($filePath);
            if ($contents !== false) {
                $zip->addFromString("{$zipPrefix}/{$relative}", $contents);
                $count++;
            }
        }

        return $count;
    }

    private function exportDatabaseSql(PDO $pdo, string $driver, int &$tablesCount): string
    {
        $lines = [
            '-- Safero ERP Full Database Backup',
            '-- Driver: '.$driver,
            '-- Generated: '.now()->toIso8601String(),
            '',
        ];

        if ($driver === 'sqlite') {
            $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
                ->fetchAll(PDO::FETCH_ASSOC);

            $tablesCount = count($tables);
            $lines[] = 'PRAGMA foreign_keys = OFF;';

            foreach ($tables as $table) {
                $name = $table['name'];
                $lines[] = "DROP TABLE IF EXISTS \"{$name}\";";
                $lines[] = $table['sql'].';';

                $rows = $pdo->query("SELECT * FROM \"{$name}\"")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $cols = array_map(fn ($c) => "\"{$c}\"", array_keys($row));
                    $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                    $lines[] = "INSERT INTO \"{$name}\" (".implode(', ', $cols).') VALUES ('.implode(', ', $vals).');';
                }
                $lines[] = '';
            }

            $lines[] = 'PRAGMA foreign_keys = ON;';
        } else {
            // MySQL / MariaDB pure PDO export
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $tablesCount = count($tables);

            $lines[] = 'SET FOREIGN_KEY_CHECKS = 0;';

            foreach ($tables as $name) {
                $createRow = $pdo->query("SHOW CREATE TABLE `{$name}`")->fetch(PDO::FETCH_NUM);
                $lines[] = "DROP TABLE IF EXISTS `{$name}`;";
                $lines[] = ($createRow[1] ?? '').';';

                $rows = $pdo->query("SELECT * FROM `{$name}`")->fetchAll(PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $cols = array_map(fn ($c) => "`{$c}`", array_keys($row));
                    $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), array_values($row));
                    $lines[] = "INSERT INTO `{$name}` (".implode(', ', $cols).') VALUES ('.implode(', ', $vals).');';
                }
                $lines[] = '';
            }

            $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        }

        return implode("\n", $lines);
    }

    private function executeSqlRestore(PDO $pdo, string $driver, string $sql): void
    {
        if ($driver === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = OFF;');
        } else {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');
        }

        // Split SQL statements cleanly on semicolon followed by newline
        $statements = preg_split('/;\s*[\r\n]+/', $sql) ?: [];
        foreach ($statements as $statement) {
            $trimmed = trim($statement);
            if ($trimmed === '' || str_starts_with($trimmed, '--')) {
                continue;
            }
            $pdo->exec($trimmed);
        }

        if ($driver === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys = ON;');
        } else {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1;');
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 2).' MB';
    }
}
