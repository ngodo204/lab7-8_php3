<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo user admin
        User::create([
            'fullname' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'active' => true,
        ]);

        // Tạo user thường
        User::create([
            'fullname' => 'Nguyen Van A',
            'username' => 'user1',
            'email' => 'user1@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
            'active' => true,
        ]);

        User::create([
            'fullname' => 'Tran Thi B',
            'username' => 'user2',
            'email' => 'user2@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
            'active' => false,
        ]);
    }
}
