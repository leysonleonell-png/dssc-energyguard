<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::updateOrCreate(
            ['email' => 'engr.james@dssc.edu.ph'],
            [
                'name' => 'Engr. James',
                'role' => 'DSSC Campus Engineer',
                'password' => 'dssc2026',
            ],
        );

        User::updateOrCreate(
            ['email' => 'admin.energy@dssc.edu.ph'],
            [
                'name' => 'System Admin',
                'role' => 'DSSC IT & Security Admin',
                'password' => 'dssc2026',
            ],
        );
    }
}
