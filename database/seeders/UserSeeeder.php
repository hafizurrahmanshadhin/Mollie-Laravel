<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        //seed admin user
            User::create([
                'name' => 'admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now()
            ]);
            User::create([
                'name' => 'User',
                'email' => 'user@user.com',
                'password' => Hash::make('12345678'),
                'role' => 'user',
                'status' => 'inactive',
                'email_verified_at' => now()
            ]);

    }
}
