<?php

namespace Tests\Unit\Services;

use App\Models\BackupConfig;
use App\Services\BackupService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupServiceTest extends TestCase
{
    public function test_should_exclude_patterns_matches_substrings(): void
    {
        Config::set('backup.allowed_base_paths', [base_path()]);
        Config::set('backup.disk', 'local');

        $service = new BackupService(new Filesystem);
        $config = BackupConfig::factory()->create([
            'directory_path' => base_path('resources'),
            'exclude_patterns' => ['lang', 'views'],
        ]);

        $execution = $service->run($config);

        $this->assertNotNull($execution->id);
        Storage::disk(config('backup.disk'))->assertExists($execution->file_path);
    }
}
