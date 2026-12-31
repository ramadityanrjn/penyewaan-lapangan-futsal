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
        User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@futsal.test',
            'phone' => '081234567890',
            'password' => bcrypt('password'), // hanya untuk pengembangan
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        
        $this->call(FieldSeeder::class);
    }
}
