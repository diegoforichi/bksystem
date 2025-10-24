<?php

namespace Database\Factories;

use App\Models\BackupConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BackupExecution>
 */
class BackupExecutionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'backup_config_id' => BackupConfig::factory(),
            'status' => 'completed',
            'file_path' => '1/example.zip',
            'file_size' => $this->faker->numberBetween(1024, 10_485_760),
            'started_at' => now()->subMinutes(5),
            'completed_at' => now(),
            'error_message' => null,
        ];
    }
}
