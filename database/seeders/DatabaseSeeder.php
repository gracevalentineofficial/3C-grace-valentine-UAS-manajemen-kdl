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

        User::create([
            'nama' => 'Grace',
            'email' => 'grace@admin.com',
            'status' => 'PX',
            'peran' => true,
            'password' => Hash::make('123123123'),
        ]);

        User::create([
            'nama' => 'Ridho',
            'email' => 'ridho@admin.com',
            'status' => 'PB',
            'peran' => true,
            'password' => Hash::make('123123123'),
        ]);

        User::create([
            'nama' => 'Tata',
            'email' => 'tata@admin.com',
            'status' => 'PB',
            'peran' => true,
            'password' => Hash::make('123123123'),
        ]);
    }
}
