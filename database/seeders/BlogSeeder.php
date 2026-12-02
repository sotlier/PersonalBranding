<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use Illuminate\Database\Seeder;
use RuntimeException;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::query()->get();

        if ($categories->count() < 3) {
            throw new RuntimeException('Run CategorySeeder before BlogSeeder.');
        }

        $commentCounts = range(1, 25);
        shuffle($commentCounts);

        Blog::factory()
            ->count(25)
            ->recycle($categories)
            ->create()
            ->each(function (Blog $blog, int $index) use ($commentCounts): void {
                BlogComment::factory()
                    ->count($commentCounts[$index])
                    ->for($blog)
                    ->create();
            });
    }
}
