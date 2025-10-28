<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'author 1',
            'email' => 'author1@example.com',
        ]);

          User::factory()->create([
            'name' => 'author 2',
            'email' => 'author2@example.com',
        ]);
    }
}
