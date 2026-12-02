<?php

namespace Database\Factories;

use App\Models\Portfolio;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Portfolio>
 */
class PortfolioFactory extends Factory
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
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake('en_US')->realTextBetween(180, 400),
            'cover_image_path' => null,
            'published_at' => fake('en_US')->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
