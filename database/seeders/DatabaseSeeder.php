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

        // Import products from Fake Store API
        $this->call(\Database\Seeders\ProductSeeder::class);

        // Assign product images from storage/app/public/products if present
        $this->call(\Database\Seeders\AssignProductImagesSeeder::class);

        // Create an admin user for testing
        $this->call(\Database\Seeders\AdminUserSeeder::class);
    }
}
