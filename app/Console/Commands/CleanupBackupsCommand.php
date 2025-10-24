<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CleanupBackupsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backups:cleanup {--minutes=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Elimina respaldos locales más antiguos que el umbral configurado';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $disk = Storage::disk(config('backup.disk'));

        if ($disk->getAdapter()::class !== \League\Flysystem\Local\LocalFilesystemAdapter::class) {
            $this->info('Limpieza solo aplicable a disco local. Omite.');

            return self::SUCCESS;
        }

        $minutes = (int) ($this->option('minutes') ?? config('backup.keep_local_for_minutes'));
        $threshold = now()->subMinutes($minutes);

        $root = 'backups';
        $paths = $disk->allFiles($root);

        $deleted = 0;
        foreach ($paths as $path) {
            $meta = $disk->lastModified($path);
            if ($meta && $threshold->timestamp > $meta) {
                $disk->delete($path);
                $deleted++;
            }
        }

        $this->info("Eliminados {$deleted} archivos antiguos.");
        Log::channel('backups')->info('Limpieza de respaldos', [
            'deleted' => $deleted,
            'threshold_minutes' => $minutes,
        ]);

        return self::SUCCESS;
    }
}
