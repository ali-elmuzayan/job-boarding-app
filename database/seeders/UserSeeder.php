<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate([
                'email' => 'admin@gmail.com',
            ],[
                'name' => 'Admin ',
                'password'=> bcrypt('password'),
                'email_verified_at'=> now(),
                'role'=> 'admin',
        ]);

        // User::create([
        //     'name' => 'User ',
        //     'email' => 'user@gmail.com',
        //     'password'=> bcrypt('password'),
        //     'email_verified_at'=> now(),
        //     'role'=> 'user',
        // ]);

        // User::create([
        //     'name' => 'Owner ',
        //     'email' => 'owner@gmail.com',
        //     'password'=> bcrypt('password'),
        //     'email_verified_at'=> now(),
        //     'role'=> 'owner',
        // ]);        
    }
}
