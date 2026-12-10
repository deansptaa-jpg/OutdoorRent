<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@outdoorrent.test',
            ],
            [
                'name' => 'Admin OutdoorRent',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}