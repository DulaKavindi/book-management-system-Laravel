<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update a predictable set of test users
        $users = [
            ['name' => 'Test User', 'email' => 'test@example.com', 'password' => 'secret123', 'phone' => '+1 (555) 000-0001', 'membership' => 'MEM-000'],
            ['name' => 'John Doe', 'email' => 'john@example.com', 'password' => 'password', 'phone' => '+1 (555) 123-4567', 'membership' => 'MEM-001'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'password' => 'password', 'phone' => '+1 (555) 987-6543', 'membership' => 'MEM-002'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => bcrypt($u['password']),
                    'phone' => $u['phone'],
                    'membership' => $u['membership'],
                ]
            );
        }
    }
}
