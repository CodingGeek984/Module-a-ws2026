<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ViewSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('views')->insert([
            ['advert_id' => 2, 'user_id' => 3, 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(2)],
            ['advert_id' => 4, 'user_id' => 2, 'created_at' => $now->copy()->subDay(), 'updated_at' => $now->copy()->subDay()],
            ['advert_id' => 5, 'user_id' => 3, 'created_at' => $now->copy()->subHours(5), 'updated_at' => $now->copy()->subHours(5)],
            ['advert_id' => 6, 'user_id' => 2, 'created_at' => $now->copy()->subHours(3), 'updated_at' => $now->copy()->subHours(2)],
        ]);
    }
}
