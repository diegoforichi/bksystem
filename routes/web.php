<?php

use App\Http\Controllers\Admin\BackupConfigController;
use App\Http\Controllers\Api\BackupExecutionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth.basic.backup'])
    ->prefix('admin/backups')
    ->name('admin.backups.')
    ->group(function (): void {
        Route::get('/', [BackupConfigController::class, 'index'])->name('index');
        Route::get('/create', [BackupConfigController::class, 'create'])->name('create');
        Route::post('/', [BackupConfigController::class, 'store'])->name('store');
        Route::get('/{backupConfig}', [BackupConfigController::class, 'show'])->name('show');
        Route::get('/{backupConfig}/edit', [BackupConfigController::class, 'edit'])->name('edit');
        Route::put('/{backupConfig}', [BackupConfigController::class, 'update'])->name('update');
        Route::delete('/{backupConfig}', [BackupConfigController::class, 'destroy'])->name('destroy');
        Route::post('/{backupConfig}/run', [BackupExecutionController::class, 'runFromAdmin'])->name('run');
        Route::patch('/{backupConfig}/toggle', [BackupConfigController::class, 'toggle'])->name('toggle');

        Route::get('/{backupConfig}/databases/create', [\App\Http\Controllers\Admin\BackupDatabaseController::class, 'create'])->name('databases.create');
        Route::post('/{backupConfig}/databases', [\App\Http\Controllers\Admin\BackupDatabaseController::class, 'store'])->name('databases.store');
        Route::get('/{backupConfig}/databases/{database}/edit', [\App\Http\Controllers\Admin\BackupDatabaseController::class, 'edit'])->name('databases.edit');
        Route::put('/{backupConfig}/databases/{database}', [\App\Http\Controllers\Admin\BackupDatabaseController::class, 'update'])->name('databases.update');
        Route::delete('/{backupConfig}/databases/{database}', [\App\Http\Controllers\Admin\BackupDatabaseController::class, 'destroy'])->name('databases.destroy');

        Route::match(['GET', 'POST'], '/logout', function (Request $request) {
            $request->session()->forget('backup_auth');
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $realm = config('app.name').' Respaldos';

            return response('Sesión cerrada. Vuelve a ingresar tus credenciales cuando quieras reingresar.', 401, [
                'WWW-Authenticate' => sprintf('Basic realm="%s"', $realm),
                'Cache-Control' => 'no-store',
            ]);
        })->name('logout');

        Route::get('/logs', function () {
            $path = storage_path('logs/backups.log');
            $content = File::exists($path) ? File::get($path) : '';

            return Response::make('<pre style="white-space:pre-wrap">'.e($content).'</pre>');
        })->name('logs');
    });
