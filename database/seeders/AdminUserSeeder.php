<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin_1',
            'email' => 'admin1@example.com',
            'password' => bcrypt('pass1word123'),
            'role' => 'admin'
        ]);
    }
}