<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos')->insert([
            ['id' => 1, 'categoria_id' => 1, 'nombre' => 'heeeeee333', 'precio' => 0.01, 'imagen' => 'productos/oEyotA425BwOHZoYX1xCMvNKhO8i21SILpSo3maH.jpg', 'descripcion' => 'xxxxx'],
            ['id' => 3, 'categoria_id' => 1, 'nombre' => 'Hemolitan', 'precio' => 0.01, 'imagen' => 'productos/VHkNW03pPOmqQ4NBgaAvPAazCYM030bbkSyd6I6t.jpg', 'descripcion' => 'vitamina'],
            ['id' => 6, 'categoria_id' => 3, 'nombre' => 'Pelota', 'precio' => 15.00, 'imagen' => 'productos/Z9u9brzIxQPv7oMbG8XUx2z4ojWpTFqccE0Zi2Xy.jpg', 'descripcion' => 'Pelota para mascota'],
            ['id' => 9, 'categoria_id' => 3, 'nombre' => 'PRODUCTO "X"', 'precio' => 0.02, 'imagen' => 'productos/f4H2CmJabmIs4x4E6VWjUdcU6tK3hMdKUYb1CSow.png', 'descripcion' => 'XXXXXXXX'],
            ['id' => 15, 'categoria_id' => 2, 'nombre' => '232323', 'precio' => 23.00, 'imagen' => 'productos/yaAdUTZYSRUVuUiXIbOz7obCuFkvGCPgAYo1XIXf.jpg', 'descripcion' => 'xd'],
            ['id' => 16, 'categoria_id' => 1, 'nombre' => 'Correa ajustable para perros', 'precio' => 20.00, 'imagen' => 'productos/Qdcok2V1A2GpH59bj1elx9XtbXzRLBxwe6IbpmSe.jpg', 'descripcion' => 'Correa de nylon ajustable con cierre de seguridad'],
            ['id' => 17, 'categoria_id' => 2, 'nombre' => 'Juguete mordedor de caucho', 'precio' => 15.00, 'imagen' => 'productos/jm6sd6W8GQ2L8DflzHSkjjYXJDv8wrjWEaeWr4h9.jpg', 'descripcion' => 'Mordedor resistente, ideal para el cuidado dental'],
            ['id' => 19, 'categoria_id' => 1, 'nombre' => 'Bebedero portátil', 'precio' => 10.00, 'imagen' => 'productos/muJhEE7FQCm9P7fwdgUjtCPvNxc20ItyJSf0gNCK.jpg', 'descripcion' => 'Bebedero plegable para viajes'],
            ['id' => 20, 'categoria_id' => 2, 'nombre' => 'Rascador para gatos', 'precio' => 30.00, 'imagen' => 'productos/Cu6bZ7T9EA6Z0WpDmbMkFGZdJf2UMOWrCNn5lN0c.jpg', 'descripcion' => 'Rascador con postes de sisal y base acolchada'],
            ['id' => 18, 'categoria_id' => 3, 'nombre' => 'Cama para mascotas', 'precio' => 0.01, 'imagen' => 'productos/FSRmksQFoCpbdjjI8gvtEtgjJWLnH0w1yhRCFULk.jpg', 'descripcion' => 'Cama acolchada para perros y gatos, lavable'],
        ]);
    }
}
