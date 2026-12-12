<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (!is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Set INITIAL_ADMIN_PASSWORD to a password of at least 12 characters before seeding.');
        }

        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);
    }
}
