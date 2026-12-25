<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'article_id'  => Article::inRandomOrder()->value('id') ?? Article::factory(),
            'user_id'     => User::inRandomOrder()->value('id') ?? User::factory(),
            'text'        => fake()->realText(120),
            'is_approved' => fake()->boolean(70),
        ];
    }
}