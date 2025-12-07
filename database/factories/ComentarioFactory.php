<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comentario>
 */
class ComentarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'autor' => fake()->name(),
            'email' => fake()->safeEmail(),
            'contenido' => fake()->paragraph(),
            'calificacion' => fake()->numberBetween(1, 5),
            'aprobado' => fake()->boolean(70),
            'fecha_comentario' => fake()->dateTimeBetween('-6 months', 'now'),
            'ip_address' => fake()->ipv4(),

        ];
    }
}
