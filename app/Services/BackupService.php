<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * Pencadangan dan pemulihan tanpa bergantung pada mysqldump/shell,
 * sehingga berjalan di XAMPP Windows maupun shared hosting.
 */
class BackupService
{
    public const DIR = 'backups';

    public function backupDatabase(?int $userId = null): Backup
    {
        $pdo = DB::connection()->getPdo();
        $name = 'db-' . now()->format('Ymd-His') . '.sql';
        $tmp = tempnam(sys_get_temp_dir(), 'dbk');
        $fh = fopen($tmp, 'w');
        fwrite($fh, "-- Fauzan Academic Web database backup\n-- Dibuat: " . now()->toDateTimeString() . "\n");
        fwrite($fh, "SET FOREIGN_KEY_CHECKS=0;\nSET NAMES utf8mb4;\n\n");

        $tables = array_map(fn ($r) => array_values((array) $r)[0], DB::select('SHOW TABLES'));
        foreach ($tables as $table) {
            $create = (array) DB::selectOne("SHOW CREATE TABLE `{$table}`");
            fwrite($fh, "DROP TABLE IF EXISTS `{$table}`;\n" . array_values($create)[1] . ";\n\n");
            $stmt = $pdo->query("SELECT * FROM `{$table}`");
            $batch = [];
            $cols = null;
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $cols ??= array_keys($row);
                $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row);
                $batch[] = '(' . implode(',', $vals) . ')';
                if (count($batch) >= 200) {
                    fwrite($fh, $this->insert($table, $cols, $batch));
                    $batch = [];
                }
            }
            if ($batch) {
                fwrite($fh, $this->insert($table, $cols, $batch));
            }
            fwrite($fh, "\n");
        }
        fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($fh);

        Storage::disk('private')->putFileAs(self::DIR, new \Illuminate\Http\File($tmp), $name);
        @unlink($tmp);

        return Backup::create(['type' => 'database', 'file_name' => $name, 'size' => Storage::disk('private')->size(self::DIR . '/' . $name), 'created_by' => $userId]);
    }

    private function insert(string $table, array $cols, array $rows): string
    {
        $c = implode(',', array_map(fn ($x) => "`{$x}`", $cols));
        return "INSERT INTO `{$table}` ({$c}) VALUES\n" . implode(",\n", $rows) . ";\n";
    }

    public function backupFiles(?int $userId = null): Backup
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP zip belum aktif. Aktifkan extension=zip di php.ini.');
        }
        $name = 'files-' . now()->format('Ymd-His') . '.zip';
        $target = Storage::disk('private')->path(self::DIR . '/' . $name);
        @mkdir(dirname($target), 0775, true);

        $zip = new ZipArchive();
        if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat arsip ZIP.');
        }
        $this->addDir($zip, public_path('uploads'), 'uploads');
        $this->addDir($zip, storage_path('app/private/books'), 'private/books');
        $this->addDir($zip, storage_path('app/private/previews'), 'private/previews');
        $zip->close();

        return Backup::create(['type' => 'files', 'file_name' => $name, 'size' => filesize($target), 'created_by' => $userId]);
    }

    private function addDir(ZipArchive $zip, string $dir, string $prefix): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file->isFile() && $file->getFilename() !== '.gitignore') {
                $rel = $prefix . '/' . str_replace('\\', '/', substr($file->getPathname(), strlen($dir) + 1));
                $zip->addFile($file->getPathname(), $rel);
            }
        }
    }

    /** Memulihkan database dari berkas .sql (hasil backupDatabase). */
    public function restoreDatabase(string $absolutePath): int
    {
        $sql = file_get_contents($absolutePath);
        if ($sql === false || ! str_contains($sql, 'Fauzan Academic Web database backup')) {
            throw new RuntimeException('Berkas bukan cadangan database aplikasi ini.');
        }
        $pdo = DB::connection()->getPdo();
        $count = 0;
        foreach ($this->splitStatements($sql) as $statement) {
            $pdo->exec($statement);
            $count++;
        }
        app(SettingService::class)->flush();
        return $count;
    }

    /** Memecah SQL menjadi pernyataan, aman terhadap titik koma di dalam string. */
    private function splitStatements(string $sql): \Generator
    {
        $buf = '';
        $inString = false;
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            if (! $inString && $ch === '-' && ($sql[$i + 1] ?? '') === '-' && ($i === 0 || $sql[$i - 1] === "\n")) {
                $nl = strpos($sql, "\n", $i);
                $i = $nl === false ? $len : $nl;
                continue;
            }
            $buf .= $ch;
            if ($ch === "'" ) {
                $backslashes = 0;
                for ($j = $i - 1; $j >= 0 && $sql[$j] === '\\'; $j--) {
                    $backslashes++;
                }
                if ($backslashes % 2 === 0) {
                    $inString = ! $inString;
                }
            } elseif ($ch === ';' && ! $inString) {
                $stmt = trim($buf);
                $buf = '';
                if ($stmt !== ';' && $stmt !== '') {
                    yield $stmt;
                }
            }
        }
        if (trim($buf) !== '') {
            yield trim($buf);
        }
    }

    /** Memulihkan berkas unggahan dari ZIP hasil backupFiles. */
    public function restoreFiles(string $absolutePath): int
    {
        $zip = new ZipArchive();
        if ($zip->open($absolutePath) !== true) {
            throw new RuntimeException('Arsip ZIP tidak dapat dibuka.');
        }
        $count = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if (str_contains($entry, '..') || str_ends_with($entry, '/')) {
                continue; // cegah path traversal
            }
            if (str_starts_with($entry, 'uploads/')) {
                $dest = public_path($entry);
            } elseif (str_starts_with($entry, 'private/books/') || str_starts_with($entry, 'private/previews/')) {
                $dest = storage_path('app/' . $entry);
            } else {
                continue;
            }
            if (preg_match('/\.(php|phtml|phar|htaccess)$/i', $entry)) {
                continue;
            }
            @mkdir(dirname($dest), 0775, true);
            file_put_contents($dest, $zip->getFromIndex($i));
            $count++;
        }
        $zip->close();
        return $count;
    }

    public function path(Backup $backup): string
    {
        return Storage::disk('private')->path(self::DIR . '/' . $backup->file_name);
    }
}
