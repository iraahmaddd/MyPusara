<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KuburSeeder::class);

        // Cipta admin untuk login
      User::firstOrCreate(
    ['email' => 'admin@gmail.com'],
    [
        'name' => 'Admin Kubur',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
    ]   
);

    }
}
