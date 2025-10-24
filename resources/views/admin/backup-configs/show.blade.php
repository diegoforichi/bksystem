@extends('layouts.admin')

@section('content')
    <div class="max-w-6xl mx-auto py-10 space-y-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">{{ $backupConfig->name }}</h1>
                <p class="text-sm text-gray-500">Token: <span class="font-mono">{{ $backupConfig->token }}</span></p>
            </div>
            <div class="flex space-x-3">
                <form action="{{ route('admin.backups.toggle', $backupConfig) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded {{ $backupConfig->is_active ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                        {{ $backupConfig->is_active ? 'Pausar respaldos' : 'Reanudar respaldos' }}
                    </button>
                </form>
                <form action="{{ route('admin.backups.run', $backupConfig) }}" method="POST" onsubmit="return confirm('¿Ejecutar respaldo ahora?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Ejecutar ahora</button>
                </form>
                <a href="{{ route('admin.backups.edit', $backupConfig) }}" class="px-4 py-2 bg-blue-600 text-white rounded">Editar</a>
                <form action="{{ route('admin.backups.destroy', $backupConfig) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta configuración? Esta acción no se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Eliminar</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="p-4 bg-green-100 text-green-800 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 bg-red-100 text-red-800 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded p-6 space-y-3">
                <h2 class="text-lg font-semibold">Detalles</h2>
                <div>
                    <span class="text-sm text-gray-500">Directorio</span>
                    <p class="font-mono text-sm">{{ $backupConfig->directory_path }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Conexión de base de datos</span>
                    <p class="text-sm">{{ $backupConfig->database_connection ?? 'No configurada' }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Estado</span>
                    <p>
                        @if ($backupConfig->is_active)
                            <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded">Activo</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-200 rounded">Inactivo</span>
                        @endif
                    </p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Último respaldo</span>
                    <p class="text-sm">{{ optional($backupConfig->last_executed_at)->diffForHumans() ?? 'Nunca' }}</p>
                </div>
                @if ($backupConfig->exclude_patterns)
                    <div>
                        <span class="text-sm text-gray-500">Exclusiones</span>
                        <ul class="text-sm list-disc list-inside">
                            @foreach ($backupConfig->exclude_patterns as $pattern)
                                <li>{{ $pattern }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="bg-white shadow rounded p-6">
                <h2 class="text-lg font-semibold mb-2">Uso del endpoint</h2>
                <div class="bg-gray-50 p-4 rounded text-sm font-mono break-all">
                    POST {{ config('app.url') }}/api/backup/{{ $backupConfig->token }}
                </div>
                <p class="text-xs text-gray-500 mt-2">Envía una petición POST desde el orquestador que prefieras (cron externo, CI/CD, Apps Script, etc.) utilizando este token.</p>
            </div>
        </div>

        <div class="bg-white shadow rounded">
            <div class="px-6 py-4 border-b flex items-center justify-between space-x-3">
                <h2 class="text-lg font-semibold">Bases configuradas</h2>
                <div class="ml-auto flex items-center space-x-2">
                    <a href="{{ route('admin.backups.index') }}" class="text-sm text-gray-600 hover:underline">← Volver a perfiles</a>
                    <a href="{{ route('admin.backups.databases.create', $backupConfig) }}" class="px-3 py-2 bg-blue-600 text-white rounded text-sm">Agregar base</a>
                </div>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3">Etiqueta</th>
                        <th class="px-4 py-3">Host</th>
                        <th class="px-4 py-3">Base</th>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($backupConfig->databases as $database)
                        <tr class="border-b">
                            <td class="px-4 py-3 text-sm">{{ $database->label ?? '—' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $database->host }}:{{ $database->port }}</td>
                            <td class="px-4 py-3 text-sm">{{ $database->database }}</td>
                            <td class="px-4 py-3 text-sm">{{ $database->username }}</td>
                            <td class="px-4 py-3 text-right text-sm space-x-2">
                                <a href="{{ route('admin.backups.databases.edit', [$backupConfig, $database]) }}" class="text-blue-600 hover:underline">Editar</a>
                                <form action="{{ route('admin.backups.databases.destroy', [$backupConfig, $database]) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta base?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay bases configuradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white shadow rounded">
            <div class="px-6 py-4 border-b">
                <h2 class="text-lg font-semibold">Historial de ejecuciones</h2>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Archivo</th>
                        <th class="px-4 py-3">Tamaño</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($executions as $execution)
                        <tr class="border-b">
                            <td class="px-4 py-3 text-sm">{{ $execution->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded {{ $execution->status === 'completed' ? 'text-green-800 bg-green-100' : 'text-red-800 bg-red-100' }}">
                                    {{ ucfirst($execution->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm font-mono">{{ $execution->file_path ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $execution->file_size ? number_format($execution->file_size / 1024 / 1024, 2) . ' MB' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">Sin ejecuciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($executions->hasPages())
                <div class="px-6 py-4">
                    {{ $executions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
