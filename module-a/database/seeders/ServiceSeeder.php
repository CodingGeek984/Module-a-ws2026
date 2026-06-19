<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('services')->insert([
            [
                'id' => 1,
                'advert_id' => 8,
                'type' => 'vip',
                'expires_at' => $now->copy()->addDays(5),
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subDays(2),
            ],
            [
                'id' => 2,
                'advert_id' => 4,
                'type' => 'top',
                'expires_at' => $now->copy()->addDays(2),
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subDay(),
            ],
            [
                'id' => 3,
                'advert_id' => 6,
                'type' => 'vip',
                'expires_at' => $now->copy()->addDays(6),
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subDay(),
            ],
        ]);
    }
}
