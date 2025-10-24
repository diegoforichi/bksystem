<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BackupConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'directory_path',
        'database_connection',
        'token',
        'exclude_patterns',
        'is_active',
        'last_executed_at',
    ];

    protected $attributes = [
        'exclude_patterns' => '[]',
    ];

    protected function casts(): array
    {
        return [
            'exclude_patterns' => 'array',
            'is_active' => 'boolean',
            'last_executed_at' => 'datetime',
        ];
    }

    public function databases(): HasMany
    {
        return $this->hasMany(BackupDatabase::class);
    }

    protected static function booted(): void
    {
        static::creating(function (self $config): void {
            if (! $config->token) {
                $config->token = self::generateToken();
            }
        });
    }

    public function executions(): HasMany
    {
        return $this->hasMany(BackupExecution::class);
    }

    public static function factoryToken(): string
    {
        return self::generateToken();
    }

    private static function generateToken(): string
    {
        return bin2hex(random_bytes(16));
    }
}
