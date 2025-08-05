<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('permisos')->insert([
            ['id' => 6,  'nombre' => 'ver_usuario'],
            ['id' => 7,  'nombre' => 'guardar_usuario'],
            ['id' => 8,  'nombre' => 'editar_usuario'],
            ['id' => 9,  'nombre' => 'eliminar_usuario'],
            ['id' => 10, 'nombre' => 'ver_rol'],
            ['id' => 11, 'nombre' => 'guardar_rol'],
            ['id' => 12, 'nombre' => 'editar_rol'],
            ['id' => 13, 'nombre' => 'eliminar_rol'],
            ['id' => 14, 'nombre' => 'asignar_rol'],
            ['id' => 15, 'nombre' => 'ver_mascota'],
            ['id' => 16, 'nombre' => 'guardar_mascota'],
            ['id' => 17, 'nombre' => 'editar_mascota'],
            ['id' => 18, 'nombre' => 'eliminar_mascota'],
            ['id' => 19, 'nombre' => 'ver_cliente'],
            ['id' => 20, 'nombre' => 'guardar_cliente'],
            ['id' => 21, 'nombre' => 'editar_cliente'],
            ['id' => 22, 'nombre' => 'eliminar_cliente'],
            ['id' => 23, 'nombre' => 'ver_servicio'],
            ['id' => 24, 'nombre' => 'guardar_servicio'],
            ['id' => 25, 'nombre' => 'editar_servicio'],
            ['id' => 26, 'nombre' => 'eliminar_servicio'],
            ['id' => 27, 'nombre' => 'ver_producto'],
            ['id' => 28, 'nombre' => 'guardar_producto'],
            ['id' => 29, 'nombre' => 'editar_producto'],
            ['id' => 30, 'nombre' => 'eliminar_producto'],
            ['id' => 31, 'nombre' => 'ver_registro_inventario'],
            ['id' => 32, 'nombre' => 'guardar_registro_inventario'],
            ['id' => 33, 'nombre' => 'ver_ajuste_inventario'],
            ['id' => 34, 'nombre' => 'guardar_ajuste_inventario'],
            ['id' => 35, 'nombre' => 'ver_almacen'],
            ['id' => 36, 'nombre' => 'guardar_almacen'],
            ['id' => 37, 'nombre' => 'editar_almacen'],
            ['id' => 38, 'nombre' => 'eliminar_almacen'],
            ['id' => 39, 'nombre' => 'ver_venta'],
            ['id' => 40, 'nombre' => 'guardar_venta'],
            ['id' => 41, 'nombre' => 'ver_pago'],
            ['id' => 42, 'nombre' => 'ver_orden_servicio'],
            ['id' => 43, 'nombre' => 'guardar_orden_servicio'],
            ['id' => 44, 'nombre' => 'ver_reporte_venta'],
            ['id' => 45, 'nombre' => 'ver_reporte_orden_servicio'],
            ['id' => 46, 'nombre' => 'ver_asignacion'],
        ]);
    }
}

