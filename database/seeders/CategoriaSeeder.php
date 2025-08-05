<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['id' => 1, 'nombre' => 'Accesorios', 'descripcion' => '.'],
            ['id' => 2, 'nombre' => 'Juguetes', 'descripcion' => '.'],
            ['id' => 3, 'nombre' => 'Mobiliarios', 'descripcion' => '.'],
        ]);
    }
}

