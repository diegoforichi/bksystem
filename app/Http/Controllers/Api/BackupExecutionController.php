<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BackupConfig;
use App\Models\BackupConfig as BackupConfigModel;
use App\Services\BackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BackupExecutionController extends Controller
{
    public function __construct(private BackupService $service) {}

    public function store(Request $request, string $token): JsonResponse
    {
        $config = BackupConfig::query()
            ->where('token', $token)
            ->where('is_active', true)
            ->first();

        if (! $config) {
            return response()->json([
                'message' => 'Configuración no encontrada o inactiva.',
            ], Response::HTTP_NOT_FOUND);
        }

        $rateKey = 'backup:'.$config->id;
        $rateMinutes = (int) config('backup.rate_limit_minutes', 5);

        if ($rateMinutes > 0 && RateLimiter::tooManyAttempts($rateKey, 1)) {
            $seconds = RateLimiter::availableIn($rateKey);

            return response()->json([
                'message' => sprintf('El respaldo se puede volver a solicitar en %d segundos.', $seconds),
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }

        RateLimiter::hit($rateKey, $rateMinutes * 60);

        try {
            $execution = $this->service->run($config);
        } catch (Throwable $throwable) {
            return response()->json([
                'message' => 'Error generando el respaldo.',
                'error' => $throwable->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return response()->json([
            'message' => 'Respaldo generado correctamente.',
            'execution_id' => $execution->id,
            'status' => $execution->status,
            'download_path' => $execution->file_path,
            'download_url' => Storage::disk(config('backup.disk'))->url($execution->file_path),
            'file_size' => $execution->file_size,
        ]);
    }

    public function runFromAdmin(Request $request, BackupConfigModel $backupConfig)
    {
        $rateKey = 'backup:'.$backupConfig->id;
        $rateMinutes = (int) config('backup.rate_limit_minutes', 5);

        if ($rateMinutes > 0 && \Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 1)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($rateKey);

            return redirect()->back()->with('status', "Espera {$seconds} segundos antes de reintentar.");
        }

        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, $rateMinutes * 60);

        try {
            $execution = $this->service->run($backupConfig);

            return redirect()->route('admin.backups.show', $backupConfig)
                ->with('status', 'Respaldo en admin completado: '.$execution->file_path);
        } catch (\Throwable $e) {
            return redirect()->back()->with('status', 'Error: '.$e->getMessage());
        }
    }
}
