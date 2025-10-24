<?php

namespace Tests\Feature\Admin;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class BackupConfigControllerTest extends TestCase
{
    private function withBasicAuthHeaders(): array
    {
        Config::set('backup.admin_user', 'admin');
        Config::set('backup.admin_password_hash', password_hash('secret', PASSWORD_BCRYPT));

        $basic = base64_encode('admin:secret');

        return [
            'Authorization' => 'Basic '.$basic,
        ];
    }

    public function test_lista_configuraciones_accesible_con_auth_basica(): void
    {
        $headers = $this->withBasicAuthHeaders();

        $response = $this->get(route('admin.backups.index'), $headers);
        $response->assertStatus(200);
    }

    public function test_crea_configuracion_valida(): void
    {
        Config::set('backup.allowed_base_paths', [base_path()]);
        $headers = $this->withBasicAuthHeaders();

        $payload = [
            'name' => 'Demo',
            'directory_path' => base_path('resources'),
            'database_connection' => null,
            'exclude_patterns' => "vendor\nnode_modules",
            'is_active' => 1,
        ];

        $response = $this->post(route('admin.backups.store'), $payload, $headers);
        $response->assertRedirect();

        $this->assertDatabaseHas('backup_configs', [
            'name' => 'Demo',
        ]);
    }
}
