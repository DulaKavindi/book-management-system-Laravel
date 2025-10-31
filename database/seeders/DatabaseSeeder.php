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

        // Keep existing factory call if you want sample users, then seed the test user
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Seed a predictable test user, default categories and sample books for local testing
        $this->call([
            BookCategorySeeder::class,
            TestUserSeeder::class,
            BooksSeeder::class,
        ]);
    }
}
