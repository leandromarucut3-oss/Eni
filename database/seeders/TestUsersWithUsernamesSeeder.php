<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersWithUsernamesSeeder extends Seeder
{
    /**
     * Seed the database with test users that have usernames.
     */
    public function run(): void
    {
        $testUsers = [
            [
                'name' => 'John Developer',
                'email' => 'john.dev@example.com',
                'username' => 'johndev',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Sarah Designer',
                'email' => 'sarah.design@example.com',
                'username' => 'sarahdesign',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Mike Manager',
                'email' => 'mike.manager@example.com',
                'username' => 'mikemanager',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Emma Investor',
                'email' => 'emma.investor@example.com',
                'username' => 'emmainvestor',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Alex Trader',
                'email' => 'alex.trader@example.com',
                'username' => 'alextrader',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Lisa Entrepreneur',
                'email' => 'lisa.entrepreneur@example.com',
                'username' => 'lisaentrepreneur',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($testUsers as $userData) {
            $password = $userData['password'];
            $userData['password'] = Hash::make($password);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            $this->command->info("Created test user: {$user->name} (@{$user->username})");
        }
    }
}
