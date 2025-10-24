<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBackupConfigRequest;
use App\Http\Requests\UpdateBackupConfigRequest;
use App\Models\BackupConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BackupConfigController extends Controller
{
    public function index(Request $request): View
    {
        $configs = BackupConfig::query()
            ->latest()
            ->paginate(perPage: 10);

        return view('admin.backup-configs.index', [
            'configs' => $configs,
        ]);
    }

    public function create(): View
    {
        return view('admin.backup-configs.create');
    }

    public function store(StoreBackupConfigRequest $request): RedirectResponse
    {
        $config = BackupConfig::create($this->transform($request));

        return redirect()
            ->route('admin.backups.show', $config)
            ->with('status', 'Configuración creada correctamente.');
    }

    public function show(BackupConfig $backupConfig): View
    {
        $backupConfig->load('databases');

        $executions = $backupConfig->executions()
            ->latest()
            ->paginate(perPage: 10);

        return view('admin.backup-configs.show', [
            'backupConfig' => $backupConfig,
            'executions' => $executions,
        ]);
    }

    public function edit(BackupConfig $backupConfig): View
    {
        return view('admin.backup-configs.edit', [
            'backupConfig' => $backupConfig,
        ]);
    }

    public function update(UpdateBackupConfigRequest $request, BackupConfig $backupConfig): RedirectResponse
    {
        $backupConfig->update($this->transform($request));

        return redirect()
            ->route('admin.backups.show', $backupConfig)
            ->with('status', 'Configuración actualizada correctamente.');
    }

    public function destroy(BackupConfig $backupConfig): RedirectResponse
    {
        $backupConfig->delete();

        return redirect()
            ->route('admin.backups.index')
            ->with('status', 'Configuración eliminada correctamente.');
    }

    public function toggle(BackupConfig $backupConfig): RedirectResponse
    {
        $backupConfig->update([
            'is_active' => ! $backupConfig->is_active,
        ]);

        return back()->with('status', $backupConfig->is_active ? 'Perfil reactivado.' : 'Perfil pausado.');
    }

    private function transform(StoreBackupConfigRequest|UpdateBackupConfigRequest $request): array
    {
        $data = $request->validated();

        $patterns = collect(
            is_array($data['exclude_patterns'] ?? null)
                ? $data['exclude_patterns']
                : explode("\n", (string) ($data['exclude_patterns'] ?? ''))
        )
            ->map(static fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $data['exclude_patterns'] = $patterns;
        $data['is_active'] = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : true;
        // ya no usamos database_connection en UI
        unset($data['database_connection']);

        return $data;
    }
}
