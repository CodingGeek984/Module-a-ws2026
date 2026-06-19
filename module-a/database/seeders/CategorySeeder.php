<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'name' => 'LEGO'],
            ['id' => 2, 'name' => 'Board Games'],
            ['id' => 3, 'name' => 'Books'],
            ['id' => 4, 'name' => 'Souvenirs'],
            ['id' => 5, 'name' => 'Action Figures'],
            ['id' => 6, 'name' => 'Puzzles'],
            ['id' => 7, 'name' => 'Trading Cards'],
        ]);
    }
}
