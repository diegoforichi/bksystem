<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBackupDatabaseRequest;
use App\Http\Requests\UpdateBackupDatabaseRequest;
use App\Models\BackupConfig;
use App\Models\BackupDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BackupDatabaseController extends Controller
{
    public function create(BackupConfig $backupConfig): View
    {
        return view('admin.backup-databases.create', compact('backupConfig'));
    }

    public function store(StoreBackupDatabaseRequest $request, BackupConfig $backupConfig): RedirectResponse
    {
        $backupConfig->databases()->create($request->validated());

        return redirect()
            ->route('admin.backups.show', $backupConfig)
            ->with('status', 'Base de datos agregada correctamente.');
    }

    public function edit(BackupConfig $backupConfig, BackupDatabase $database): View
    {
        return view('admin.backup-databases.edit', compact('backupConfig', 'database'));
    }

    public function update(UpdateBackupDatabaseRequest $request, BackupConfig $backupConfig, BackupDatabase $database): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $database->update($data);

        return redirect()
            ->route('admin.backups.show', $backupConfig)
            ->with('status', 'Base de datos actualizada correctamente.');
    }

    public function destroy(BackupConfig $backupConfig, BackupDatabase $database): RedirectResponse
    {
        $database->delete();

        return redirect()
            ->route('admin.backups.show', $backupConfig)
            ->with('status', 'Base de datos eliminada correctamente.');
    }
}
