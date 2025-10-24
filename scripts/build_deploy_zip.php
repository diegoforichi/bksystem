<?php

declare(strict_types=1);

$base = realpath(__DIR__ . '/..');
if ($base === false) {
    fwrite(STDERR, "No se pudo resolver la raíz del proyecto.\n");
    exit(1);
}

$deployDir = $base . DIRECTORY_SEPARATOR . 'deploy';
if (! is_dir($deployDir) && ! mkdir($deployDir, 0777, true)) {
    fwrite(STDERR, "No se pudo crear el directorio deploy/.\n");
    exit(1);
}

$zipName = 'hosting_update_' . date('Ymd_His') . '.zip';
$zipPath = $deployDir . DIRECTORY_SEPARATOR . $zipName;

$files = [
    'app/Http/Controllers/Admin/BackupConfigController.php',
    'app/Http/Requests/StoreBackupConfigRequest.php',
    'app/Http/Requests/UpdateBackupConfigRequest.php',
    'app/Rules/SafeDirectoryPath.php',
    'routes/web.php',
    'resources/views/admin/backup-configs/index.blade.php',
    'resources/views/admin/backup-configs/show.blade.php',
    'scripts/clear_cache.php',
    'database/database.sqlite',
];

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "No se pudo abrir {$zipPath}\n");
    exit(1);
}

$missing = [];
foreach ($files as $rel) {
    $abs = $base . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $rel);
    if (! is_file($abs)) {
        $missing[] = $rel;
        continue;
    }

    // Agregar con la misma ruta relativa para que al descomprimir queden en su lugar
    $zip->addFile($abs, $rel);
}

$zip->close();

echo "ZIP creado: {$zipPath}\n";
if ($missing) {
    echo "Advertencia - archivos no encontrados (revisa si debes incluirlos):\n  - " . implode("\n  - ", $missing) . "\n";
}


