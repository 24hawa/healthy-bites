<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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

        // Create an Admin User
        User::create([
            'name' => 'Healthy Bites Admin',
            'email' => 'admin@healthybites.com',
            'password' => Hash::make('password123'), // Your test password
            'is_admin' => true, // Flag to identify them as admin
        ]);

        $this->call([
            DietPlanSeeder::class,
            HealthyBitesSeeder::class,
            MealSeeder::class
        ]);
    }
}
