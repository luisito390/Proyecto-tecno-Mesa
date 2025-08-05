<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        
        DB::table('usuarios')->insert([
            [
                'id' => 1,
                'tipo_id' => 3,
                'name' => 'Luis Fernando',
                'cedula' => '7987833',
                'celular' => '63489070',
                'email' => 'admin@gmail.com',
                'email_verified_at' => null,
                'genero' => '1',
                'password' => Hash::make('12345678'),
                'estado' => '1',
            ],
            [
                'id' => 2,
                'tipo_id' => 1,
                'name' => 'antonio',
                'cedula' => '9001545',
                'celular' => '75644955',
                'email' => 'antionio@gmail.com',
                'email_verified_at' => null,
                'genero' => '1',
                'password' => Hash::make('87654321'),
                'estado' => '1',
            ],
            [
                'id' => 3,
                'tipo_id' => 3,
                'name' => 'Maria',
                'cedula' => '4322573',
                'celular' => '61528040',
                'email' => 'maria123@gmail.com',
                'email_verified_at' => null,
                'genero' => '2',
                'password' => Hash::make('12345678'),
                'estado' => '1',
            ],
            [
                'id' => 4,
                'tipo_id' => 1,
                'name' => 'andres chavez',
                'cedula' => '7987832',
                'celular' => '63489070',
                'email' => 'andres@gmail.com',
                'email_verified_at' => null,
                'genero' => '1',
                'password' => Hash::make('87654321'),
                'estado' => '1',
            ],
        ]);
    }
}
