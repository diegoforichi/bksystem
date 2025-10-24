<?php

use Illuminate\Support\Facades\Artisan;

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Console\Kernel $kernel */
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$commands = [
    'cache:clear',
    'config:clear',
    'route:clear',
    'view:clear',
];

foreach ($commands as $command) {
    Artisan::call($command);
    echo "Ejecutado {$command}".PHP_EOL;
}

echo 'Cachés limpiadas correctamente.'.PHP_EOL;

