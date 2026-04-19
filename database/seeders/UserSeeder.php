<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       User::create([
    'npm' => 12345678,
    'username' => 'admin',
    'first_name' => 'Admin',
    'last_name' => 'User',
    'email' => 'admin@gmail.com',
    'password' => Hash::make('password'),
]);
    }
}