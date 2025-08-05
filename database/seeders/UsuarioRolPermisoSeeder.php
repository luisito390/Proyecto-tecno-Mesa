<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioRolPermisoSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        // Usuario 1: Luis Fernando (admin total) - se le asignan todos los roles_permisos existentes
        $rolesPermisos = DB::table('roles_permisos')->get();

        foreach ($rolesPermisos as $rp) {
            $data[] = [
                'usuario_id' => 1,
                'rol_id' => $rp->role_id,
                'permiso_id' => $rp->permiso_id,
            ];
        }

        // Usuario 2: Antonio (ventas y servicios)
        $ventasPermisos = [39, 40, 41, 42, 43];
        $serviciosPermisos = [23, 24, 25, 26];
        foreach ($ventasPermisos as $permiso) {
            $data[] = ['usuario_id' => 2, 'rol_id' => 1, 'permiso_id' => $permiso];
        }
        foreach ($serviciosPermisos as $permiso) {
            $data[] = ['usuario_id' => 2, 'rol_id' => 4, 'permiso_id' => $permiso];
        }

        // Usuario 3: Maria (mascotas y clientes)
        $mascotasPermisos = [15, 16, 17, 18];
        $clientesPermisos = [19, 20, 21, 22];
        foreach ($mascotasPermisos as $permiso) {
            $data[] = ['usuario_id' => 3, 'rol_id' => 4, 'permiso_id' => $permiso];
        }
        foreach ($clientesPermisos as $permiso) {
            $data[] = ['usuario_id' => 3, 'rol_id' => 4, 'permiso_id' => $permiso];
        }

        // Usuario 4: Andres Chávez (inventarios y almacenes)
        $inventarioPermisos = [27, 28, 29, 30, 31, 32, 33, 34];
        $almacenPermisos = [35, 36, 37, 38];
        foreach ($inventarioPermisos as $permiso) {
            $data[] = ['usuario_id' => 4, 'rol_id' => 5, 'permiso_id' => $permiso];
        }
        foreach ($almacenPermisos as $permiso) {
            $data[] = ['usuario_id' => 4, 'rol_id' => 5, 'permiso_id' => $permiso];
        }

        DB::table('usuario_rol_permiso')->insert($data);
    }
}


