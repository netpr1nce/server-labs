<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'title' => fake()->realText(40),
            'preview_image' => fake()->randomElement(['preview.jpg', 'preview_2.jpg']),
            'full_image' => fake()->randomElement(['full.jpeg', 'full_2.jpeg']),
            'short_description' => fake()->realText(80),
            'description' => fake()->realText(400),
        ];
    }
}