<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestUsersSeeder extends Seeder
{
    /**
     * Seed the application's database with predictable local users.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $number) {
            User::updateOrCreate(
                ['email' => "usuario{$number}@gmail.com"],
                [
                    'name' => "Usuario {$number}",
                    'password' => '123456789',
                    'role' => UserRole::User,
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
