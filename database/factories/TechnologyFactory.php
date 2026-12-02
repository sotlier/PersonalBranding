<?php

namespace Database\Factories;

use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Technology>
 */
class TechnologyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake('en_US')->unique()->randomElement([
                'Laravel',
                'PHP',
                'MySQL',
                'JavaScript',
                'Bootstrap',
                'React',
                'Vue.js',
                'Tailwind CSS',
                'TypeScript',
                'Docker',
                'Git',
                'Figma',
            ]),
        ];
    }
}
