<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Olivia Carter',
                'phone' => '+77777777778',
                'email' => 'olivia@example.com',
                'password' => Hash::make('olivia_123'),
                'role' => 'moderator',
                'token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Agybay',
                'phone' => '+77777777779',
                'email' => 'agybay@gmai9.com',
                'password' => Hash::make('agybay123'),
                'role' => 'user',
                'token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Alex Stone',
                'phone' => '+77001234567',
                'email' => 'alex@example.com',
                'password' => Hash::make('alex_123'),
                'role' => 'user',
                'token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
