<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use RuntimeException;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologyIds = Technology::query()->pluck('id');

        if ($technologyIds->isEmpty()) {
            throw new RuntimeException('Run TechnologySeeder before PortfolioSeeder.');
        }

        Portfolio::factory()
            ->count(15)
            ->create()
            ->each(fn (Portfolio $portfolio) => $portfolio->technologies()->attach($technologyIds->random()));
    }
}
