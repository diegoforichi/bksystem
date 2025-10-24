<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupDatabase extends Model
{
    protected $fillable = [
        'backup_config_id',
        'label',
        'host',
        'port',
        'database',
        'username',
        'password',
    ];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'username' => 'encrypted',
            'password' => 'encrypted',
        ];
    }

    public function config(): BelongsTo
    {
        return $this->belongsTo(BackupConfig::class, 'backup_config_id');
    }
}
