@extends('layouts.admin')

@section('content')
    <div class="max-w-6xl mx-auto py-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Configuraciones de respaldo</h1>
            <a href="{{ route('admin.backups.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nueva configuración</a>
        </div>

        @if (session('status'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Directorio</th>
                        <th class="px-4 py-3">Último respaldo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($configs as $config)
                        <tr class="border-b">
                            <td class="px-4 py-3 font-medium">{{ $config->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $config->directory_path }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($config->last_executed_at)
                                    {{ $config->last_executed_at->format('d/m/Y H:i') }}
                                @else
                                    <span class="text-gray-500">Nunca</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded {{ $config->is_active ? 'text-green-800 bg-green-100' : 'text-yellow-800 bg-yellow-100' }}">
                                    {{ $config->is_active ? 'Activo' : 'Pausado' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-sm space-x-3">
                                <form action="{{ route('admin.backups.toggle', $config) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 text-xs font-semibold rounded {{ $config->is_active ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }} hover:bg-opacity-80">
                                        {{ $config->is_active ? 'Pausar' : 'Reanudar' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.backups.run', $config) }}" method="POST" class="inline" onsubmit="return confirm('¿Ejecutar respaldo ahora?');">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700">Ejecutar</button>
                                </form>
                                <a href="{{ route('admin.backups.show', $config) }}" class="text-blue-600 hover:underline">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">Aún no hay configuraciones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $configs->links() }}
        </div>
    </div>
@endsection
