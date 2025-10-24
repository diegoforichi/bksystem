@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto py-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Editar base de datos</h1>
            <a href="{{ route('admin.backups.show', $backupConfig) }}" class="text-sm text-gray-600 hover:underline">← Volver a perfil</a>
        </div>

        <form method="POST" action="{{ route('admin.backups.databases.update', [$backupConfig, $database]) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Etiqueta (opcional)</label>
                <input name="label" value="{{ old('label', $database->label) }}" class="mt-1 block w-full border rounded px-3 py-2" />
                @error('label')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Host</label>
                    <input name="host" value="{{ old('host', $database->host) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                    @error('host')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Puerto</label>
                    <input name="port" type="number" value="{{ old('port', $database->port) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                    @error('port')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre de base de datos</label>
                <input name="database" value="{{ old('database', $database->database) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                <p class="text-xs text-gray-500 mt-1">Ej: ganadolocal</p>
                @error('database')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Usuario</label>
                <input name="username" value="{{ old('username', $database->username) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                <p class="text-xs text-gray-500 mt-1">Ej: root, acme, etc.</p>
                @error('username')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Contraseña (dejar vacío para mantener)</label>
                <input name="password" type="password" class="mt-1 block w-full border rounded px-3 py-2" />
                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.backups.show', $backupConfig) }}" class="px-4 py-2 bg-gray-100 rounded">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
            </div>
        </form>
    </div>
@endsection
