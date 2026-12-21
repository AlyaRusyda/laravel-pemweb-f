<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'alya@ums.ac.id'],
            [
                'name' => 'Alya',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'azkia@ums.ac.id'],
            [
                'name' => 'Azkia',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'yulia@ums.ac.id'],
            [
                'name' => 'Yulia',
                'password' => Hash::make('password'),
            ]
        );

        // Alya menjadi admin pengelola kategori
        User::where('email', 'alya@ums.ac.id')->update(['is_admin' => true]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
