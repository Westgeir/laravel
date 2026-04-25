<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    protected $model = Article::class;

    public function definition(): array
    {
        $title = fake()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'category' => fake()->randomElement(['Город', 'Образование', 'Технологии', 'Культура']),
            'preview' => fake()->realText(140),
            'body' => fake()->paragraphs(5, true),
            'published_at' => fake()->dateTimeBetween('-2 months')->format('Y-m-d'),
        ];
    }
}
