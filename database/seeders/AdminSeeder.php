<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('admins')->insert([
            'username' => 'Admin1',
            'email'    => 'info.gurukulinternational@gmail.com1',
            'password' => Hash::make('$Admin#%@^2025#'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
