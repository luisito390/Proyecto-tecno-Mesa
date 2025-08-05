<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlmacenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('almacenes')->insert([
            ['id' => 1, 'nombre' => 'ALMACEN "A"', 'descripcion' => 'ZONA CENTRO'],
            ['id' => 2, 'nombre' => 'ALMACEN "B"', 'descripcion' => 'ZONA NORTE'],
            ['id' => 3, 'nombre' => 'ALMACEN "C"', 'descripcion' => 'ZONA SUR'],
        ]);
    }
}

