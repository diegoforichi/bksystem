<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel de respaldos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('admin.backups.index') }}" class="text-lg font-semibold">Respaldos</a>
            <div class="flex items-center space-x-4 text-sm">
                <span class="text-gray-500">{{ config('app.name') }}</span>
                <a href="{{ route('admin.backups.logout') }}" class="text-gray-600 hover:text-gray-900" onclick="return confirm('¿Cerrar sesión? Debes volver a ingresar usuario y contraseña.');">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
