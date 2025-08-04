<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        User::factory()->superAdmin()->create([
            'name' => 'Super Admin',
            'password' => bcrypt('superadmin123')
        ]);

        // Create Admin
        User::factory()->admin()->create([
            'name' => 'Administrator',
            'password' => bcrypt('admin12345')
        ]);

        // Create dummy users (optional)
        User::factory(5)->create();
    }
}
