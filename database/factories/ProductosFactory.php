<?php

namespace Database\Factories;

use App\Models\Productos;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;


/**
 * @extends Factory<Model>
 */
class ProductosFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(2),
            'descripcion' => fake()->sentence(2),
            'precio' => fake()->numberBetween(100, 9999),
            'imagen' => fake()->sentence(2),
        ];
    }
}
