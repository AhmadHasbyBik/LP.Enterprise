<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Cadangan basis data berbasis PHP murni (tanpa mysqldump/exec) agar berjalan di shared hosting cPanel.
 * Menghasilkan berkas .sql.gz berisi struktur + data seluruh tabel.
 */
class DatabaseDump
{
    public const DIRECTORY = 'backups';

    public static function directory(): string
    {
        $path = storage_path('app/private/'.self::DIRECTORY);
        File::ensureDirectoryExists($path);

        return $path;
    }

    /** Buat cadangan baru dan kembalikan path absolutnya. */
    public static function create(): string
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $pdo = $connection->getPdo();
        $file = self::directory().'/db-'.now()->format('Y-m-d-His').'.sql.gz';
        $gz = gzopen($file, 'wb6');

        if ($gz === false) {
            throw new RuntimeException(__('Tidak dapat menulis berkas cadangan.'));
        }

        $write = fn (string $line) => gzwrite($gz, $line."\n");

        $write('-- '.__('Cadangan basis data').' '.config('app.name').' — '.now()->toDateTimeString());
        $write('-- Driver: '.$driver);

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $write('SET NAMES utf8mb4;');
            $write('SET FOREIGN_KEY_CHECKS=0;');
        }

        foreach (self::tables($driver) as $table) {
            $write('');
            $write("-- Tabel {$table}");

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $create = (array) DB::selectOne("SHOW CREATE TABLE `{$table}`");
                $write("DROP TABLE IF EXISTS `{$table}`;");
                $write(array_values($create)[1].';');
            } elseif ($driver === 'sqlite') {
                $sql = DB::selectOne("SELECT sql FROM sqlite_master WHERE type='table' AND name = ?", [$table])->sql ?? null;
                $write("DROP TABLE IF EXISTS \"{$table}\";");
                $sql && $write($sql.';');
            }

            $q = $driver === 'sqlite' ? '"' : '`';

            DB::table($table)->orderByRaw('1')->chunk(500, function ($rows) use ($write, $table, $pdo, $q): void {
                $values = [];

                foreach ($rows as $row) {
                    $values[] = '('.collect((array) $row)->map(fn ($v) => $v === null ? 'NULL' : (is_int($v) || is_float($v) ? (string) $v : $pdo->quote((string) $v)))->implode(',').')';
                }

                if ($values) {
                    $columns = collect((array) $rows->first())->keys()->map(fn ($c) => $q.$c.$q)->implode(',');
                    $write("INSERT INTO {$q}{$table}{$q} ({$columns}) VALUES\n".implode(",\n", $values).';');
                }
            });
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $write('SET FOREIGN_KEY_CHECKS=1;');
        }

        gzclose($gz);

        return $file;
    }

    /** @return array<int, string> */
    public static function tables(string $driver): array
    {
        if ($driver === 'sqlite') {
            return collect(DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name"))->pluck('name')->all();
        }

        return collect(DB::select('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\''))->map(fn ($r) => array_values((array) $r)[0])->all();
    }

    /** @return array<int, array{name: string, size: int, time: int}> */
    public static function list(): array
    {
        return collect(File::files(self::directory()))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.sql.gz'))
            ->map(fn ($f) => ['name' => $f->getFilename(), 'size' => $f->getSize(), 'time' => $f->getMTime()])
            ->sortByDesc('time')
            ->values()
            ->all();
    }

    /** Simpan hanya N cadangan terbaru. */
    public static function prune(int $keep = 14): int
    {
        $old = array_slice(self::list(), $keep);

        foreach ($old as $f) {
            File::delete(self::directory().'/'.$f['name']);
        }

        return count($old);
    }

    public static function path(string $name): ?string
    {
        $name = basename($name);
        $path = self::directory().'/'.$name;

        return preg_match('/^db-[\d-]+\.sql\.gz$/', $name) && is_file($path) ? $path : null;
    }
}
