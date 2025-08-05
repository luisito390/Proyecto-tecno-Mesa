<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clientes')->insert([
            [
                'id' => 1,
                'tipo' => 'particular',
                'nombre' => 'Miguel',
                'apellido' => 'Torres',
                'razon_social' => 'MiguelT',
                'nit' => '87654321',
                'direccion' => 'Av. Banzer',
                'celular' => '79876543',
                'email' => 'miguel.torres@gmail.com',
                'genero' => 'm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'tipo' => 'empresa',
                'nombre' => 'lucas',
                'apellido' => 'ortega',
                'razon_social' => 'xd',
                'nit' => '34343434',
                'direccion' => 'sdfsdf',
                'celular' => '43434',
                'email' => 'fsdffsdfsd',
                'genero' => 'm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
