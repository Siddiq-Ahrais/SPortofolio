<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the admin user.
     * Only creates if no admin exists yet.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sportofolio.dev'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('password'),
            ]
        );
    }
}
