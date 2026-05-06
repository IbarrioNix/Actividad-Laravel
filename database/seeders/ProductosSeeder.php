<?php

namespace Database\Seeders;
use App\Models\Productos;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       /* Productos::create([
            'titulo' => 'Celular',
            'descripcion' => 'Celular chido',
            'precio' => 500,
            'imagen' => 'celular.jpg',
        ]);*/

        Productos::factory()->count(2)->create();
    }
}
