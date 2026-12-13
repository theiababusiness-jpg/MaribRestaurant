<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\File;
use ZipArchive;

class BackupController extends Controller
{
    public function index()
    {
        return view('engineer.backup', [
            'files' => $this->backupFiles(),
        ]);
    }

    public function create()
    {
        @set_time_limit(300);

        if (! class_exists(ZipArchive::class)) {
            return back()->withErrors(['backup' => 'إضافة ZipArchive غير متوفرة على الخادم.']);
        }

        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $filename = 'backup-'.now()->format('Ymd-His').'.zip';
        $path = $dir.'/'.$filename;

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->withErrors(['backup' => 'تعذر إنشاء ملف النسخة الاحتياطية.']);
        }

        $zip->addFromString('database.sql', $this->dumpDatabase());
        $zip->addFromString('settings.json', json_encode(SiteSetting::first()?->toArray() ?? [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        $zip->addFromString('manifest.json', json_encode([
            'generated_at' => now()->toDateTimeString(),
            'app_url' => config('app.url'),
            'laravel_version' => app()->version(),
            'media_note' => 'media/ contains public images copied when available',
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        foreach ($this->mediaDirectories() as $mediaDir) {
            if (! File::isDirectory($mediaDir)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($mediaDir, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($mediaDir) + 1));
                    $zip->addFile($file->getPathname(), 'media/'.$relative);
                }
            }
        }

        $zip->close();

        return back()->with('success', 'تم إنشاء النسخة الاحتياطية: '.$filename);
    }

    public function download(string $filename)
    {
        $path = $this->safePath($filename);

        abort_unless($path && File::exists($path), 404);

        return response()->download($path);
    }

    public function destroy(string $filename)
    {
        $path = $this->safePath($filename);

        if ($path && File::exists($path)) {
            File::delete($path);
        }

        return back()->with('success', 'تم حذف النسخة الاحتياطية.');
    }

    private function backupFiles(): array
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        return collect(File::files($dir))
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.zip'))
            ->map(fn ($file) => [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'date' => date('Y-m-d H:i', $file->getMTime()),
            ])
            ->sortByDesc('name')
            ->values()
            ->all();
    }

    private function safePath(string $filename): ?string
    {
        $base = basename($filename);

        if ($base !== $filename || ! str_ends_with($base, '.zip')) {
            return null;
        }

        return storage_path('app/backups/'.$base);
    }

    private function mediaDirectories(): array
    {
        $dirs = [public_path('images')];
        $publicHtml = base_path('../public_html/images');

        if ($publicHtml !== public_path('images')) {
            $dirs[] = $publicHtml;
        }

        return $dirs;
    }

    private function dumpDatabase(): string
    {
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if ($driver === 'sqlite') {
            $database = config("database.connections.{$connection}.database");

            return $database && $database !== ':memory:' && File::exists($database)
                ? '-- SQLite: copy the database file directly from the server storage for a full backup.'.PHP_EOL
                : '-- SQLite database unavailable.'.PHP_EOL;
        }

        $pdo = app('db')->connection()->getPdo();
        $lines = ['-- Marib backup generated '.now()->toDateTimeString(), 'SET foreign_key_checks = 0;'];

        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $create = $pdo->query('SHOW CREATE TABLE `'.$table.'`')->fetch(\PDO::FETCH_ASSOC);
            $lines[] = $create['Create Table'] ?? '';
            $lines[] = '';

            $rows = $pdo->query('SELECT * FROM `'.$table.'`')->fetchAll(\PDO::FETCH_ASSOC);
            foreach (array_chunk($rows, 100) as $chunk) {
                if (! $chunk) {
                    continue;
                }

                $columns = array_keys($chunk[0]);
                $columnList = '`'.implode('`, `', $columns).'`';
                $values = collect($chunk)->map(function ($row) use ($pdo) {
                    return '('.collect($row)->map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v))->implode(', ').')';
                })->implode(', ');

                $lines[] = 'INSERT INTO `'.$table."` ({$columnList}) VALUES {$values};";
            }

            $lines[] = '';
        }

        $lines[] = 'SET foreign_key_checks = 1;';

        return implode(PHP_EOL, $lines);
    }
}
