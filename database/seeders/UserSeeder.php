<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Test' ,
            'last_name' => 'User',
            'email' => 'test@example.com',
            'password' => Hash::make('pass1234'),
        ]);

        User::create([
            'first_name' => 'Test' ,
            'last_name' => 'User 2',
            'email' => 'test2@example.com',
            'password' => Hash::make('pass1234'),
        ]);

        User::create([
            'first_name' => 'Test' ,
            'last_name' => 'User',
            'email' => 'test3@example.com',
            'password' => Hash::make('pass1234'),
        ]);

        User::create([
            'first_name' => 'Test' ,
            'last_name' => 'User4',
            'email' => 'test4@example.com',
            'password' => Hash::make('pass1234'),
        ]);

        User::create([
            'first_name' => 'Test' ,
            'last_name' => 'User5',
            'email' => 'test5@example.com',
            'password' => Hash::make('pass1234'),
        ]);
    }
}
