<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles_permisos')->insert([
            // Rol 3 - Gestión de Usuarios
            ['role_id' => 3, 'permiso_id' => 6],
            ['role_id' => 3, 'permiso_id' => 7],
            ['role_id' => 3, 'permiso_id' => 8],
            ['role_id' => 3, 'permiso_id' => 9],
            ['role_id' => 3, 'permiso_id' => 10],
            ['role_id' => 3, 'permiso_id' => 11],
            ['role_id' => 3, 'permiso_id' => 12],
            ['role_id' => 3, 'permiso_id' => 13],
            ['role_id' => 3, 'permiso_id' => 14],
            ['role_id' => 3, 'permiso_id' => 46],

            // Rol 4 - Gestión de Mascotas
            ['role_id' => 4, 'permiso_id' => 15],
            ['role_id' => 4, 'permiso_id' => 16],
            ['role_id' => 4, 'permiso_id' => 17],
            ['role_id' => 4, 'permiso_id' => 18],
            ['role_id' => 4, 'permiso_id' => 19],
            ['role_id' => 4, 'permiso_id' => 20],
            ['role_id' => 4, 'permiso_id' => 21],
            ['role_id' => 4, 'permiso_id' => 22],
            ['role_id' => 4, 'permiso_id' => 23],
            ['role_id' => 4, 'permiso_id' => 24],
            ['role_id' => 4, 'permiso_id' => 25],
            ['role_id' => 4, 'permiso_id' => 26],

            // Rol 5 - Gestión de Inventario
            ['role_id' => 5, 'permiso_id' => 27],
            ['role_id' => 5, 'permiso_id' => 28],
            ['role_id' => 5, 'permiso_id' => 29],
            ['role_id' => 5, 'permiso_id' => 30],
            ['role_id' => 5, 'permiso_id' => 31],
            ['role_id' => 5, 'permiso_id' => 32],
            ['role_id' => 5, 'permiso_id' => 33],
            ['role_id' => 5, 'permiso_id' => 34],
            ['role_id' => 5, 'permiso_id' => 35],
            ['role_id' => 5, 'permiso_id' => 36],
            ['role_id' => 5, 'permiso_id' => 37],
            ['role_id' => 5, 'permiso_id' => 38],

            // Rol 1 - Gestión de Ventas
            ['role_id' => 1, 'permiso_id' => 39],
            ['role_id' => 1, 'permiso_id' => 40],
            ['role_id' => 1, 'permiso_id' => 41],
            ['role_id' => 1, 'permiso_id' => 42],
            ['role_id' => 1, 'permiso_id' => 43],

            // Rol 2 - Reportes
            ['role_id' => 2, 'permiso_id' => 44],
            ['role_id' => 2, 'permiso_id' => 45],
        ]);
    }
}
