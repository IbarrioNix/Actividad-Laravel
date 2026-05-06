<?php

namespace Database\Seeders;
use App\Models\Tarea;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TareaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*Tarea::create([
            'titulo' => 'Vacaciones',
            'descripcion' => 'Del 30 de Marzo al 10 de Abril',
            'fecha' => '2026-03-20',
            'atendido' => 0,
        ]);
        Tarea::create([
            'titulo' => 'Vacaciones2',
            'descripcion' => 'Del 30 de Marzo al 10 de Abril',
            'fecha' => '2026-03-20',
            'atendido' => 0,
        ]);
        Tarea::create([
            'titulo' => 'Vacaciones3',
            'descripcion' => 'Del 30 de Marzo al 10 de Abril',
            'fecha' => '2026-03-20',
            'atendido' => 0,
        ]);*/

        Tarea::factory()->count(2)->create();
    }
}
