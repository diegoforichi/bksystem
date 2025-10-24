<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CleanupDriveBackupsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backups:cleanup-drive 
                            {--disk=google : Disco a limpiar}
                            {--path=backups : Carpeta base}
                            {--days=10 : Borra archivos con más de N días}
                            {--keep=20 : Mantiene solo los N más recientes}';

    /**
     * The console command description.
     */
    protected $description = 'Elimina respaldos antiguos del disco configurado (Google Drive, SFTP, etc.).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $diskName = (string) $this->option('disk');
        $path = (string) $this->option('path');
        $days = (int) $this->option('days');
        $keep = (int) $this->option('keep');

        $disk = Storage::disk($diskName);

        $this->info("Limpiando disco '{$diskName}' en '{$path}'.");

        $items = collect($disk->listContents($path, true))
            ->filter(fn ($meta) => ($meta['type'] ?? null) === 'file')
            ->sortByDesc(fn ($meta) => $meta['timestamp'] ?? $meta['lastModified'] ?? 0)
            ->values();

        $this->info('Total archivos encontrados: '.$items->count());

        if ($days > 0) {
            $threshold = now()->subDays($days)->timestamp;
            $items = $items->filter(fn ($meta) => ($meta['timestamp'] ?? $meta['lastModified'] ?? 0) >= $threshold);
            $this->info("Después de filtrar por {$days} día(s): {$items->count()} archivos.");
        }

        $toDelete = $keep > 0 ? $items->slice($keep) : collect();

        $deleted = 0;
        foreach ($toDelete as $meta) {
            if (! isset($meta['path'])) {
                continue;
            }

            $disk->delete($meta['path']);
            $this->line(' Eliminado: '.$meta['path']);
            $deleted++;
        }

        $this->info("Total eliminados: {$deleted} archivo(s).");

        Log::channel('backups')->info('Cleanup remoto', [
            'disk' => $diskName,
            'deleted' => $deleted,
            'days' => $days,
            'keep' => $keep,
            'path' => $path,
        ]);

        return self::SUCCESS;
    }
}
