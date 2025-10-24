@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto py-10">
        <h1 class="text-2xl font-bold mb-6">Editar configuración de respaldo</h1>

        <form method="POST" action="{{ route('admin.backups.update', $backupConfig) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input name="name" value="{{ old('name', $backupConfig->name) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Directorio a respaldar</label>
                <input name="directory_path" value="{{ old('directory_path', $backupConfig->directory_path) }}" required class="mt-1 block w-full border rounded px-3 py-2" />
                @error('directory_path')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Patrones a excluir (uno por línea)</label>
                <textarea name="exclude_patterns" rows="4" class="mt-1 block w-full border rounded px-3 py-2">{{ old('exclude_patterns', implode("\n", $backupConfig->exclude_patterns ?? [])) }}</textarea>
                <p class="text-xs text-gray-500">Ejemplos: resources/app/icss, public/uploads/tmp</p>
                @error('exclude_patterns')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="is_active" value="1" class="mr-2" {{ old('is_active', $backupConfig->is_active) ? 'checked' : '' }} />
                <label class="text-sm font-medium text-gray-700">Activo</label>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.backups.show', $backupConfig) }}" class="px-4 py-2 bg-gray-100 rounded">Cancelar</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Actualizar</button>
            </div>
        </form>
    </div>
@endsection
