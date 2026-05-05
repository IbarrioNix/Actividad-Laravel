<?php

namespace Database\Factories;

use App\Models\Tarea;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tarea>
 */
class TareaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /*return [
            'titulo'      => Str::random(30),
            'descripcion' => Str::random(120),
            'fecha'       => Carbon::now(),
            'atendido'    => rand(0, 1),
            ];*/

        return [
            'titulo'      => fake()->sentence(2),
            'descripcion' => fake()->paragraph(nbSentences: 3),
            'fecha'       => Carbon::now()->addDays(rand(1,30)),
            'atendido'    => 0,
            ];

    }
}
