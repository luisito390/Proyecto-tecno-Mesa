<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipos')->insert([
            ['id' => 1, 'nombre' => 'recepcionista'],
            ['id' => 3, 'nombre' => 'medico veterinario'],
        ]);
    }
}

