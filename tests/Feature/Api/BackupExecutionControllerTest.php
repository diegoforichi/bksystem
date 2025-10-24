<?php

namespace Tests\Feature\Api;

use App\Models\BackupConfig;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupExecutionControllerTest extends TestCase
{
    public function test_ejecuta_respaldo_por_token_valido(): void
    {
        Config::set('backup.allowed_base_paths', [base_path()]);
        Config::set('backup.disk', 'local');

        $config = BackupConfig::factory()->create([
            'directory_path' => base_path('resources'),
            'database_connection' => null,
            'is_active' => true,
        ]);

        $response = $this->postJson(route('api.backups.execute', ['token' => $config->token]));

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'execution_id', 'status', 'download_path', 'download_url']);

        Storage::disk(config('backup.disk'))->assertExists($response->json('download_path'));
    }

    public function test_falla_con_token_invalido(): void
    {
        $response = $this->postJson(route('api.backups.execute', ['token' => 'no-existe']));

        $response->assertStatus(404);
    }
}
