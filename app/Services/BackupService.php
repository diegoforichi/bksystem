<?php

namespace App\Services;

use App\Models\BackupConfig;
use App\Models\BackupExecution;
use App\Notifications\BackupFailedNotification;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Throwable;
use ZipArchive;

class BackupService
{
    public function __construct(private Filesystem $filesystem) {}

    public function run(BackupConfig $config): BackupExecution
    {
        $execution = $config->executions()->create([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $tempDirectory = storage_path('app/backup-temp/'.Str::uuid());
        $this->filesystem->ensureDirectoryExists($tempDirectory);

        try {
            Log::channel('backups')->info('Iniciando respaldo', [
                'config_id' => $config->id,
                'name' => $config->name,
                'directory' => $config->directory_path,
                'databases' => $config->databases()->count(),
            ]);
            $dumpFiles = $this->createDatabaseDumps($config, $tempDirectory);
            $archive = $this->createArchive($config, $tempDirectory, $dumpFiles);
            $archivePath = $archive['path'];
            $fileSize = $archive['size'] ?? null;

            $execution->update([
                'status' => 'completed',
                'file_path' => $archivePath,
                'file_size' => $fileSize ?? Storage::disk(config('backup.disk'))->size($archivePath),
                'completed_at' => now(),
            ]);

            $config->forceFill(['last_executed_at' => now()])->save();
            Log::channel('backups')->info('Respaldo completado', [
                'config_id' => $config->id,
                'file' => $archivePath,
                'size' => $execution->file_size,
            ]);
        } catch (Throwable $throwable) {
            $execution->update([
                'status' => 'failed',
                'error_message' => $throwable->getMessage(),
                'completed_at' => now(),
            ]);
            Log::channel('backups')->error('Respaldo falló', [
                'config_id' => $config->id,
                'error' => $throwable->getMessage(),
            ]);
            $email = (string) config('backup.notify_email');
            if ($email) {
                Notification::route('mail', $email)->notify(new BackupFailedNotification(
                    configName: $config->name,
                    directory: $config->directory_path,
                    databaseConnection: $config->databases()->pluck('database')->implode(', '),
                    errorMessage: $throwable->getMessage(),
                ));
            }
            throw $throwable;
        } finally {
            $this->filesystem->deleteDirectory($tempDirectory);
        }

        return $execution->refresh();
    }

    private function createDatabaseDumps(BackupConfig $config, string $tempDirectory): array
    {
        $dumps = [];
        $mysqldump = (string) config('backup.mysqldump', 'mysqldump');

        foreach ($config->databases as $database) {
            $dumpFile = $tempDirectory.'/mysql_'.$database->database.'.sql';
            $command = [
                $mysqldump,
                '--user='.$database->username,
                '--password='.$database->password,
                '--host='.$database->host,
                '--port='.($database->port ?? 3306),
                '--protocol=tcp',
                '--single-transaction',
                '--quick',
                '--skip-lock-tables',
                '--default-character-set=utf8mb4',
                '--routines',
                '--events',
                '--triggers',
                $database->database,
            ];

            $env = [
                'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
                'PATH' => getenv('PATH') ?: '',
            ];
            $process = new Process($command, null, $env);
            $process->setTimeout(300);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            file_put_contents($dumpFile, $process->getOutput());
            $dumps[] = $dumpFile;
        }

        if (empty($dumps)) {
            $legacy = $this->createLegacyDump($config, $tempDirectory);
            if ($legacy) {
                $dumps[] = $legacy;
            }
        }

        return $dumps;
    }

    private function createArchive(BackupConfig $config, string $tempDirectory, array $dumpFiles): array
    {
        $disk = Storage::disk(config('backup.disk'));
        $filename = Str::slug($config->name).'_'.now()->format('Ymd_His').'.zip';
        $relativePath = 'backups/'.$config->id.'/'.$filename;

        $localZip = $tempDirectory.'/archive.zip';

        $archive = new ZipArchive;
        if ($archive->open($localZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('No se pudo crear el archivo ZIP temporal.');
        }

        $this->addDirectoryToArchive($archive, $config->directory_path, $config);

        foreach ($dumpFiles as $dumpPath) {
            $name = 'db/'.basename($dumpPath);
            $archive->addFile($dumpPath, $name);
        }

        $archive->close();

        $stream = fopen($localZip, 'r');

        if (! $stream) {
            throw new \RuntimeException('No se pudo abrir el archivo ZIP temporal para subirlo.');
        }

        try {
            $disk->put($relativePath, $stream);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        $fileSize = filesize($localZip) ?: null;

        return [
            'path' => $relativePath,
            'size' => $fileSize,
        ];
    }

    private function addDirectoryToArchive(ZipArchive $archive, string $directory, BackupConfig $config): void
    {
        $directory = realpath($directory) ?: $directory;
        $excludePatterns = collect(config('backup.default_exclude_patterns'))
            ->merge($config->exclude_patterns ?? [])
            ->filter()
            ->values();

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            $pathName = $fileInfo->getPathname();
            $relativePath = ltrim(Str::after($pathName, $directory), DIRECTORY_SEPARATOR);

            if ($this->shouldExclude($relativePath, $excludePatterns)) {
                continue;
            }

            if ($fileInfo->isDir()) {
                $archive->addEmptyDir($relativePath);

                continue;
            }

            $archive->addFile($pathName, $relativePath);
        }
    }

    private function shouldExclude(string $path, iterable $patterns): bool
    {
        $normalizedPath = str_replace('\\', '/', ltrim($path, DIRECTORY_SEPARATOR));

        foreach ($patterns as $pattern) {
            $pattern = trim($pattern);

            if ($pattern === '') {
                continue;
            }

            $normalizedPattern = str_replace('\\', '/', trim($pattern));
            $normalizedPattern = ltrim($normalizedPattern, '/');

            $directoryOnly = false;
            if (Str::endsWith($normalizedPattern, '/*')) {
                $directoryOnly = true;
                $normalizedPattern = rtrim($normalizedPattern, '/*');
            }

            if ($normalizedPattern === '') {
                return true;
            }

            if ($directoryOnly) {
                if (Str::startsWith($normalizedPath, $normalizedPattern.'/')) {
                    return true;
                }
            } else {
                if ($normalizedPath === $normalizedPattern || Str::startsWith($normalizedPath, $normalizedPattern.'/')) {
                    return true;
                }
            }
        }

        return false;
    }

    private function createLegacyDump(BackupConfig $config, string $tempDirectory): ?string
    {
        $connectionName = $config->database_connection;

        if (! $connectionName) {
            return null;
        }

        $connection = Config::get("database.connections.$connectionName");

        if (! $connection) {
            return null;
        }

        if (($connection['driver'] ?? null) === 'sqlite') {
            $databasePath = $connection['database'] ?? null;

            if (! $databasePath || $databasePath === ':memory:' || ! file_exists($databasePath)) {
                return null;
            }

            $target = $tempDirectory.'/sqlite_'.basename($databasePath);
            $this->filesystem->copy($databasePath, $target);

            return $target;
        }

        if (($connection['driver'] ?? null) === 'mysql') {
            $dumpFile = $tempDirectory.'/mysql_'.$connection['database'].'.sql';
            $mysqldump = (string) config('backup.mysqldump', 'mysqldump');
            $command = [
                $mysqldump,
                '--user='.$connection['username'],
                '--password='.$connection['password'],
                '--host='.$connection['host'],
                '--port='.($connection['port'] ?? 3306),
                '--protocol=tcp',
                '--single-transaction',
                '--quick',
                '--skip-lock-tables',
                '--default-character-set=utf8mb4',
                '--routines',
                '--events',
                '--triggers',
                $connection['database'],
            ];

            $env = [
                'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
                'PATH' => getenv('PATH') ?: '',
            ];
            $process = new Process($command, null, $env);
            $process->setTimeout(300);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            file_put_contents($dumpFile, $process->getOutput());

            return $dumpFile;
        }

        return null;
    }
}
