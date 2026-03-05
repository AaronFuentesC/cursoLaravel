<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */

//Clase creada con el comando: php artisan make:factory PostFactory
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        //Factory utilizado para crear muchos datos de prueba con datos aleatorios gracias a Faker con PHP.
        return [
            'title' => $this->faker->sentence(),
            'slug'=> $this->faker->slug(),
            'content' => $this->faker->text(1000),
            'category' => $this->faker->word(),
            'published_at' => $this->faker->dateTime(),
        ];
    }
}
