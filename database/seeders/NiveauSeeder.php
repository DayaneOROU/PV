<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NiveauSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('niveaux')->insert([
            ['code' => 'L1', 'nom' => 'Licence 1', 'ordre' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'L2', 'nom' => 'Licence 2', 'ordre' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'L3', 'nom' => 'Licence 3', 'ordre' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'M1', 'nom' => 'Master 1', 'ordre' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'M2', 'nom' => 'Master 2', 'ordre' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}