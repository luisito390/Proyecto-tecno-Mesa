<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MascotaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mascotas')->insert([
            [
                'id' => 1,
                'cliente_id' => 1,
                'nombre' => 'Max',
                'edad' => 2,
                'tipo' => 'Perro',
                'raza' => 'Labrador',
                'imagen' => 'mascotas/E49HA7NCHSTEnF1nd1a5vCj2nhGtaY4hdDXHejBv.jpg',
            ],
            [
                'id' => 2,
                'cliente_id' => 2,
                'nombre' => 'Bella',
                'edad' => 3,
                'tipo' => 'Gato',
                'raza' => 'Siames',
                'imagen' => 'mascotas/VIyAKYn4M6gczCJ3tRwamKyoCDBO1K0QiiLixD3x.jpg',
            ],
        ]);
    }
}
