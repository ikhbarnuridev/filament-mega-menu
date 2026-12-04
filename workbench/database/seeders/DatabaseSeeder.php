<?php

declare(strict_types=1);

namespace Workbench\Database\Seeders;

use Illuminate\Database\Seeder;
use Workbench\App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo User', 'password' => bcrypt('password')],
        );

        User::query()->firstOrCreate(
            ['email' => 'target@example.com'],
            ['name' => 'Target User', 'password' => bcrypt('password')],
        );
    }
}
