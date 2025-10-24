<?php

$allowedBasePaths = collect([
    env('BACKUP_ALLOWED_BASE_PATH'),
    ...preg_split('/[,;]/', (string) env('BACKUP_ALLOWED_BASE_PATHS', ''), -1, PREG_SPLIT_NO_EMPTY),
])->filter()
    ->map(static fn (string $path): string => trim($path))
    ->unique()
    ->values()
    ->all();

$defaultMysqldump = function (): string {
    // Fallback sensato para Windows con XAMPP
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $candidate = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
        if (file_exists($candidate)) {
            return $candidate;
        }
    }

    return 'mysqldump';
};

return [
    'allowed_base_paths' => $allowedBasePaths,

    'default_exclude_patterns' => [
        'vendor',
        'node_modules',
        'storage/framework/cache',
        'storage/framework/sessions',
        'storage/framework/views',
        '.git',
    ],

    'disk' => env('BACKUP_DISK', 'local'),

    'admin_user' => env('BACKUP_PANEL_USER'),

    'admin_password_hash' => env('BACKUP_PANEL_PASSWORD_HASH'),

    'rate_limit_minutes' => (int) env('BACKUP_RATE_LIMIT_MINUTES', 5),

    'keep_local_for_minutes' => env('BACKUP_KEEP_LOCAL_MINUTES', 120),

    'notify_email' => env('BACKUP_NOTIFY_EMAIL'),

    // Ruta del binario mysqldump; por defecto usa un fallback según SO
    'mysqldump' => env('BACKUP_MYSQLDUMP', $defaultMysqldump()),
];
