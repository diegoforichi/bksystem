<?php

$envPath = __DIR__.'/../.env';
$hashPath = __DIR__.'/../hash.txt';
if (! file_exists($hashPath)) {
    fwrite(STDERR, "hash.txt not found\n");
    exit(1);
}
$hash = trim(file_get_contents($hashPath));
$env = file_exists($envPath) ? file_get_contents($envPath) : '';
if ($env === '') {
    fwrite(STDERR, ".env is empty or missing\n");
}
$pattern = '/^BACKUP_PANEL_PASSWORD_HASH=.*/m';
$updated = preg_replace_callback($pattern, function () use ($hash) {
    return 'BACKUP_PANEL_PASSWORD_HASH='.$hash; // keep $ literally
}, $env, -1, $count);
if ($count === 0) {
    $updated = rtrim($env).PHP_EOL.$replacement.PHP_EOL;
}
file_put_contents($envPath, $updated);
echo 'Updated BACKUP_PANEL_PASSWORD_HASH to bcrypt hash (length '.strlen($hash).")\n";
