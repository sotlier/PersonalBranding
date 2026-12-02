<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = str(fake('en_US')->unique()->catchPhrase())->title()->toString();

        return [
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => fake('en_US')->realText(1000),
            'cover_image_path' => null,
            'published_at' => fake('en_US')->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
