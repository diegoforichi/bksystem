<?php

namespace Database\Factories;

use App\Models\BackupConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BackupConfig>
 */
class BackupConfigFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'directory_path' => '/home/example/public_html/'.$this->faker->slug(),
            'database_connection' => null,
            'exclude_patterns' => [],
            'is_active' => true,
            'token' => BackupConfig::factoryToken(),
        ];
    }
}
