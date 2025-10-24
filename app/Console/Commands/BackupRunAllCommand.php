<?php

namespace App\Console\Commands;

use App\Models\BackupConfig;
use App\Services\BackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\RateLimiter;

class BackupRunAllCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backups:run-all {--force : Ignora el rate limit por perfil}';

    /**
     * The console command description.
     */
    protected $description = 'Ejecuta el respaldo de todos los perfiles activos configurados.';

    public function __construct(private BackupService $service)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $configs = BackupConfig::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        if ($configs->isEmpty()) {
            $this->info('No hay perfiles activos para respaldar.');

            return self::SUCCESS;
        }

        $total = $configs->count();
        $this->info("Iniciando respaldo de {$total} perfil(es) activos...\n");

        $success = 0;
        $failed = 0;

        foreach ($configs as $index => $config) {
            $number = $index + 1;
            $this->info("[{$number}/{$total}] {$config->name}");

            $rateKey = 'backup:'.$config->id;
            $rateMinutes = (int) config('backup.rate_limit_minutes', 5);

            if (! $this->option('force') && $rateMinutes > 0 && RateLimiter::tooManyAttempts($rateKey, 1)) {
                $seconds = RateLimiter::availableIn($rateKey);
                $this->warn("  Omitido por rate limit. Disponible en {$seconds} segundo(s).");
                $failed++;

                continue;
            }

            RateLimiter::hit($rateKey, $rateMinutes * 60);

            try {
                $started = microtime(true);
                $execution = $this->service->run($config);
                $duration = round(microtime(true) - $started, 2);
                $size = $execution->file_size ? round($execution->file_size / 1024 / 1024, 2).' MB' : 'N/D';

                $this->info("  ✓ Completado en {$duration} segundo(s). Tamaño: {$size}");
                $this->line('  Archivo: '.$execution->file_path);
                $success++;
            } catch (\Throwable $throwable) {
                $this->error('  ✗ Error: '.$throwable->getMessage());
                $failed++;
            }

            $this->newLine();
        }

        $this->info('Resumen:');
        $this->info('  Éxitosos: '.$success);
        $this->info('  Fallidos: '.$failed);

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
