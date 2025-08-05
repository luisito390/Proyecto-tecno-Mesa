<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('servicios')->insert([
            ['id' => 1, 'nombre' => 'Limpieza desparasitante', 'precio' => 34.00, 'descripcion' => 'anti pulgas'],
            ['id' => 2, 'nombre' => 'Hemograma', 'precio' => 0.01, 'descripcion' => 'garrapatas'],
            ['id' => 3, 'nombre' => 'Recorte', 'precio' => 0.01, 'descripcion' => 'para raza husky'],
            ['id' => 4, 'nombre' => 'esterilizacion', 'precio' => 25.00, 'descripcion' => 'para canes'],
            ['id' => 5, 'nombre' => 'Limpieza Dental', 'precio' => 15.00, 'descripcion' => 'Higiene bucal para perros y gatos'],
            ['id' => 6, 'nombre' => 'Corte de uñas', 'precio' => 10.00, 'descripcion' => 'Corte profesional para evitar molestias'],
            ['id' => 7, 'nombre' => 'Vacunacion', 'precio' => 50.00, 'descripcion' => 'Aplicación de vacunas esenciales'],
            ['id' => 8, 'nombre' => 'Diagnóstico general', 'precio' => 40.00, 'descripcion' => 'Revisión completa de salud'],
        ]);
    }
}
