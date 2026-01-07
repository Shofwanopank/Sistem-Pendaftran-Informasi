<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {



    Role::create(['id' => 1, 'name' => 'admin']);
    Role::create(['id' => 2, 'name' => 'user']);


        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin1@mail.com',
            'password' => Hash::make('admin123'),
            'role_id' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
