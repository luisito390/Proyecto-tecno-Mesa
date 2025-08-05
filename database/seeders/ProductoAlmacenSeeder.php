<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoAlmacenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos_almacen')->insert([
            ['id' => 1, 'producto_id' => 6,  'almacen_id' => 3, 'stock' => 0],
            ['id' => 2, 'producto_id' => 3,  'almacen_id' => 1, 'stock' => 7],
            ['id' => 4, 'producto_id' => 1,  'almacen_id' => 1, 'stock' => 31],
            ['id' => 5, 'producto_id' => 9,  'almacen_id' => 1, 'stock' => 5],
            ['id' => 6, 'producto_id' => 15, 'almacen_id' => 1, 'stock' => 0],
            ['id' => 7, 'producto_id' => 16, 'almacen_id' => 1, 'stock' => 50],
            ['id' => 8, 'producto_id' => 17, 'almacen_id' => 3, 'stock' => 50],
            ['id' => 9, 'producto_id' => 18, 'almacen_id' => 1, 'stock' => 35],
            ['id' => 10,'producto_id' => 19, 'almacen_id' => 1, 'stock' => 50],
            ['id' => 11,'producto_id' => 20, 'almacen_id' => 2, 'stock' => 40],
            ['id' => 12,'producto_id' => 9,  'almacen_id' => 3, 'stock' => 5],
        ]);
    }
}
