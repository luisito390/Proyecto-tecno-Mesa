<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TipoSeeder::class,
            UsuarioSeeder::class,
            RolSeeder::class,
            PermisoSeeder::class,
            RolesPermisosSeeder::class,
            UsuarioRolPermisoSeeder::class,
            AlmacenSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            ProductoAlmacenSeeder::class,
            ClienteSeeder::class,
            MascotaSeeder::class,
            ServicioSeeder::class,
            // Agrega aquí los siguientes seeders en el orden correcto cuando los tengas
        ]);
    }
}

