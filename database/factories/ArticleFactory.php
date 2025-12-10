<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence();
        $categories = ['News', 'Tutorials', 'Plugins', 'Tips & Tricks', 'Community'];

        return [
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(2),
            'content' => fake()->paragraphs(10, true),
            'featured_image' => 'https://picsum.photos/seed/'.fake()->numberBetween(1, 1000).'/800/450',
            'category' => fake()->randomElement($categories),
            'published_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'is_featured' => fake()->boolean(20),
            'views' => fake()->numberBetween(100, 10000),
        ];
    }
}
