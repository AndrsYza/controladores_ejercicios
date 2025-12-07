<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Articulo>
 */
class ArticuloFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'titulo' => fake()->sentence(),
            'autor' => fake()->name(),
            'contenido' => fake()->paragraphs(3, true),
            'fecha_publicacion' => fake()->dateTimeBetween('-1 year', 'now'),
            'vistas' => fake()->numberBetween(0, 10000),
            'publicado' => fake()->boolean(75),
            'imagen_url' => fake()->imageUrl(),
        ];
    }
}
