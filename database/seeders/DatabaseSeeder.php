<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'administrator@test.com',
            'password' => Hash::make('password'),
            'avatar' => '/images/avatars/avatar-1.png',
            'role' => 'administrator',
        ]);
        
        User::factory()->create([
            'name' => 'Dokter Demo',
            'email' => 'dokter@test.com',
            'password' => Hash::make('password'),
            'avatar' => '/images/avatars/avatar-1.png',
            'role' => 'dokter',
        ]);

        User::factory()->create([
            'name' => 'Apoteker Demo',
            'email' => 'apoteker@test.com',
            'password' => Hash::make('password'),
            'avatar' => '/images/avatars/avatar-1.png',
            'role' => 'apoteker',
        ]);
    }
}
