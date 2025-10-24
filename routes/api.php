<?php

use App\Http\Controllers\Api\BackupExecutionController;
use Illuminate\Support\Facades\Route;

Route::post('backup/{token}', [BackupExecutionController::class, 'store'])
    ->name('api.backups.execute');
