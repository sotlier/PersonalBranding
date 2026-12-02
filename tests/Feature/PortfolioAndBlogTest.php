<?php

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Technology;
use Database\Seeders\BlogSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PortfolioSeeder;
use Database\Seeders\TechnologySeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('database seeding creates factory-backed portfolio, blog, and comment records', function () {
    $this->seed();

    $this->assertDatabaseCount('technologies', 5);
    $this->assertDatabaseCount('categories', 3);
    $this->assertDatabaseCount('portfolios', 15);
    $this->assertDatabaseCount('blogs', 25);
    expect(Portfolio::query()->doesntHave('technologies')->count())->toBe(0);
    expect(Blog::query()->withCount('comments')->get()->pluck('comments_count')->every(fn (int $count) => $count >= 1))
        ->toBeTrue();
    expect(Blog::query()->withCount('comments')->get()->pluck('comments_count')->unique()->count())
        ->toBeGreaterThan(1);
});

test('portfolio seeding adds generated projects without changing existing records', function () {
    $oldTechnology = Technology::factory()->create();
    $existingPortfolios = Portfolio::factory()->count(15)->create();
    $originalPortfolioIds = $existingPortfolios->modelKeys();
    $oldPortfolioTitle = $existingPortfolios[0]->title;
    $existingPortfolios->each(fn (Portfolio $portfolio) => $portfolio->technologies()->attach($oldTechnology));

    $this->seed(TechnologySeeder::class);
    $this->seed(PortfolioSeeder::class);

    $this->assertDatabaseCount('portfolios', 30);
    $this->assertDatabaseHas('portfolios', [
        'id' => $originalPortfolioIds[0],
        'title' => $oldPortfolioTitle,
    ]);
    expect(Portfolio::query()->whereNotIn('id', $originalPortfolioIds)->doesntHave('technologies')->count())
        ->toBe(0);
    expect($existingPortfolios[0]->refresh()->technologies->modelKeys())
        ->toBe([$oldTechnology->id]);
});

test('category seeding uses factories without changing existing categories or blog relationships', function () {
    $category = Category::factory()->create();
    $blog = Blog::factory()->for($category)->create();

    $this->seed(CategorySeeder::class);

    $this->assertDatabaseCount('categories', 4);
    $this->assertDatabaseHas('blogs', [
        'id' => $blog->id,
        'category_id' => $category->id,
    ]);
    $this->assertDatabaseHas('categories', ['id' => $category->id]);
});

test('blog seeding adds factory-generated articles while preserving existing articles and comments', function () {
    $this->seed(CategorySeeder::class);
    $category = Category::query()->firstOrFail();
    $legacyBlog = Blog::factory()->for($category)->create([
        'title' => 'Existing article',
        'slug' => 'existing-article',
        'content' => 'Existing owner-written content.',
    ]);
    $legacyBlog->comments()->create([
        'name' => 'Legacy Reader',
        'content' => 'Existing comment.',
    ]);
    $otherBlog = Blog::factory()->for($category)->create([
        'title' => 'Owner written article',
        'slug' => 'owner-written-article',
        'content' => 'This article belongs to the site owner.',
    ]);
    $otherBlog->comments()->create([
        'name' => 'Site Reader',
        'content' => 'An existing comment.',
    ]);

    $this->seed(BlogSeeder::class);

    $this->assertDatabaseCount('blogs', 27);
    $this->assertDatabaseHas('blogs', [
        'id' => $legacyBlog->id,
        'category_id' => $category->id,
        'title' => 'Existing article',
        'slug' => 'existing-article',
        'content' => 'Existing owner-written content.',
    ]);
    $this->assertDatabaseHas('blog_comments', [
        'blog_id' => $legacyBlog->id,
        'content' => 'Existing comment.',
    ]);
    $this->assertDatabaseHas('blogs', [
        'id' => $otherBlog->id,
        'title' => 'Owner written article',
        'content' => 'This article belongs to the site owner.',
    ]);
    $this->assertDatabaseHas('blog_comments', [
        'blog_id' => $otherBlog->id,
        'name' => 'Site Reader',
        'content' => 'An existing comment.',
    ]);

    expect($legacyBlog->comments()->count())->toBe(1);
    expect(Blog::query()->whereNotIn('id', [$legacyBlog->id, $otherBlog->id])->count())
        ->toBe(25);
    expect(Blog::query()->withCount('comments')->whereNotIn('id', [$legacyBlog->id, $otherBlog->id])->get()->pluck('comments_count')->unique()->count())
        ->toBeGreaterThan(1);
});

test('the public projects page searches technologies, sorts results, and shows details by slug', function () {
    $technology = Technology::factory()->create(['name' => 'Laravel Framework']);

    $firstPortfolio = Portfolio::factory()->create([
        'title' => 'Laravel Alpha',
        'description' => 'Payments for retailers.',
        'published_at' => now()->subDays(2),
    ]);
    $firstPortfolio->technologies()->attach($technology);

    $secondPortfolio = Portfolio::factory()->create([
        'title' => 'Laravel Beta',
        'published_at' => now()->subDay(),
    ]);
    $secondPortfolio->technologies()->attach($technology);

    $response = $this->get(route('projects.index', [
        'search' => 'Laravel',
        'sort' => 'title',
        'direction' => 'asc',
    ]));

    $response->assertOk()
        ->assertSeeInOrder(['Laravel Alpha', 'Laravel Beta'])
        ->assertSee('Laravel Framework');

    $this->get(route('projects.show', $firstPortfolio))
        ->assertOk()
        ->assertSee('Payments for retailers.')
        ->assertSee('Laravel Framework')
        ->assertSee('project-placeholder.svg', false);
});

test('the public projects page paginates and exposes drafts only in local management mode', function () {
    Portfolio::factory()->count(10)->create([
        'published_at' => now()->subDay(),
    ]);
    $draft = Portfolio::factory()->create(['published_at' => null]);

    $this->get(route('projects.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('pagination')
        ->assertSee($draft->title);

    $this->get(route('projects.show', $draft))
        ->assertOk()
        ->assertSee($draft->title)
        ->assertSee('Draft');
});

test('portfolio management creates, edits, replaces, preserves, and deletes cover images', function () {
    Storage::fake('public');
    $technology = Technology::factory()->create();

    $attributes = [
        'title' => 'Accessible Storefront',
        'description' => 'A storefront made for everyone.',
        'published_at' => now()->format('Y-m-d H:i:s'),
        'technology_ids' => [$technology->id],
        'cover_image' => UploadedFile::fake()->image('first.png'),
    ];

    $this->post(route('projects.store'), $attributes)
        ->assertRedirect(route('projects.index'))
        ->assertSessionHas('success', 'Portfolio created successfully.');

    $portfolio = Portfolio::query()->where('title', $attributes['title'])->firstOrFail();
    $firstImagePath = $portfolio->cover_image_path;
    Storage::disk('public')->assertExists($firstImagePath);
    $this->assertDatabaseHas('portfolio_technologies', [
        'portfolio_id' => $portfolio->id,
        'technology_id' => $technology->id,
    ]);

    $updatedAttributes = [
        ...$attributes,
        'title' => 'Accessible Storefront V2',
    ];
    unset($updatedAttributes['cover_image']);

    $this->put(route('projects.update', $portfolio), $updatedAttributes)
        ->assertRedirect(route('projects.index'));

    $portfolio->refresh();
    expect($portfolio->cover_image_path)->toBe($firstImagePath);

    $replacementImage = UploadedFile::fake()->image('replacement.png');
    $this->put(route('projects.update', $portfolio), [
        ...$updatedAttributes,
        'cover_image' => $replacementImage,
    ])->assertRedirect(route('projects.index'));

    $portfolio->refresh();
    expect($portfolio->cover_image_path)->not->toBe($firstImagePath);
    Storage::disk('public')->assertMissing($firstImagePath);
    Storage::disk('public')->assertExists($portfolio->cover_image_path);

    $this->delete(route('projects.destroy', $portfolio))
        ->assertRedirect(route('projects.index'));

    Storage::disk('public')->assertMissing($portfolio->cover_image_path);
    $this->assertDatabaseMissing('portfolios', ['id' => $portfolio->id]);
});

test('portfolio validation rejects invalid upload sizes and missing technologies', function () {
    Storage::fake('public');
    $technology = Technology::factory()->create();

    $this->from(route('projects.index'))
        ->post(route('projects.store'), [
            'title' => 'Invalid Portfolio',
            'description' => 'Description',
            'technology_ids' => [$technology->id],
            'cover_image' => UploadedFile::fake()->image('large.png')->size(5121),
        ])
        ->assertSessionHasErrors('cover_image');

    $response = $this->followingRedirects()
        ->from(route('projects.index'))
        ->post(route('projects.store'), [
            'title' => 'Missing Technology',
            'description' => 'Description',
        ])
        ->assertOk()
        ->assertSee('is-invalid', false);

    $this->followingRedirects()
        ->from(route('projects.index'))
        ->post(route('projects.store'), [
            'title' => 'Invalid Technology Input',
            'description' => 'Description',
            'technology_ids' => 'not-an-array',
        ])
        ->assertOk()
        ->assertSee('is-invalid', false);

    $this->assertDatabaseMissing('portfolios', ['title' => 'Invalid Portfolio']);
    $this->assertDatabaseMissing('portfolios', ['title' => 'Missing Technology']);
    $this->assertDatabaseMissing('portfolios', ['title' => 'Invalid Technology Input']);
});

test('the public blog page searches title, content, and category and opens article details', function () {
    $category = Category::factory()->create(['name' => 'Laravel Learning']);
    $blog = Blog::factory()->create([
        'category_id' => $category->id,
        'title' => 'A Practical Web Development Guide',
        'content' => 'Learn to build with modern tools.',
        'published_at' => now()->subDay(),
    ]);
    $secondBlog = Blog::factory()->create([
        'category_id' => $category->id,
        'title' => 'Web Development for Business',
        'published_at' => now()->subDays(2),
    ]);
    $comment = BlogComment::factory()->for($blog)->create([
        'name' => 'Reader One',
        'content' => 'This was useful.',
    ]);

    $this->get(route('blogs.index', ['search' => 'Practical']))
        ->assertOk()
        ->assertSee($blog->title);

    $this->get(route('blogs.index', ['search' => 'modern tools']))
        ->assertOk()
        ->assertSee($blog->title);

    $this->get(route('blogs.index', [
        'search' => 'Web Development',
        'sort' => 'title',
        'direction' => 'desc',
    ]))
        ->assertOk()
        ->assertSeeInOrder([$secondBlog->title, $blog->title]);

    $this->get(route('blogs.index', ['search' => 'Laravel Learning']))
        ->assertOk()
        ->assertSee($blog->title);

    $this->get(route('blogs.show', $blog))
        ->assertOk()
        ->assertSee($blog->content)
        ->assertSee($comment->name)
        ->assertSee($comment->content);
});

test('blog management creates, edits, preserves, and deletes cover images', function () {
    Storage::fake('public');
    $category = Category::factory()->create();

    $attributes = [
        'category_id' => $category->id,
        'title' => 'Building with Laravel',
        'content' => 'An introduction to Laravel.',
        'published_at' => now()->format('Y-m-d H:i:s'),
        'cover_image' => UploadedFile::fake()->image('blog.png'),
    ];

    $this->post(route('blogs.store'), $attributes)
        ->assertRedirect(route('blogs.index'))
        ->assertSessionHas('success', 'Blog article created successfully.');

    $blog = Blog::query()->where('title', $attributes['title'])->firstOrFail();
    $originalImagePath = $blog->cover_image_path;
    expect($blog->slug)->toBe('building-with-laravel');
    Storage::disk('public')->assertExists($originalImagePath);

    $updatedAttributes = [
        ...$attributes,
        'title' => 'Building Better with Laravel',
    ];
    unset($updatedAttributes['cover_image']);

    $this->put(route('blogs.update', $blog), $updatedAttributes)
        ->assertRedirect(route('blogs.index'));

    $blog->refresh();
    expect($blog->slug)->toBe('building-better-with-laravel');
    expect($blog->cover_image_path)->toBe($originalImagePath);

    $replacementImage = UploadedFile::fake()->image('replacement-blog.png');
    $this->put(route('blogs.update', $blog), [
        ...$updatedAttributes,
        'cover_image' => $replacementImage,
    ])->assertRedirect(route('blogs.index'));

    $blog->refresh();
    expect($blog->cover_image_path)->not->toBe($originalImagePath);
    Storage::disk('public')->assertMissing($originalImagePath);

    $this->delete(route('blogs.destroy', $blog))
        ->assertRedirect(route('blogs.index'));

    Storage::disk('public')->assertMissing($blog->cover_image_path);
    $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
    $this->assertDatabaseMissing('blog_comments', ['blog_id' => $blog->id]);
});

test('blog lists paginate and expose drafts only in local management mode', function () {
    $category = Category::factory()->create();
    Blog::factory()->count(10)->create([
        'category_id' => $category->id,
        'published_at' => now()->subDay(),
    ]);
    $draft = Blog::factory()->create([
        'category_id' => $category->id,
        'published_at' => null,
    ]);

    $this->get(route('blogs.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('pagination')
        ->assertSee($draft->title);

    $this->get(route('blogs.show', $draft))
        ->assertOk()
        ->assertSee($draft->title)
        ->assertSee('Draft');
});

test('blog upload validation rejects files larger than five megabytes', function () {
    Storage::fake('public');
    $category = Category::factory()->create();

    $this->followingRedirects()
        ->from(route('blogs.index'))
        ->post(route('blogs.store'), [
            'category_id' => $category->id,
            'title' => 'Oversized Cover',
            'content' => 'Article content.',
            'cover_image' => UploadedFile::fake()->image('large-cover.png')->size(5121),
        ])
        ->assertOk()
        ->assertSee('is-invalid', false);

    $this->assertDatabaseMissing('blogs', ['title' => 'Oversized Cover']);
});

test('project, article, and comment CRUD forms render directly on their content pages', function () {
    $technology = Technology::factory()->create();
    $portfolio = Portfolio::factory()->create(['title' => 'Inline project']);
    $portfolio->technologies()->attach($technology);
    $category = Category::factory()->create();
    $blog = Blog::factory()->for($category)->create(['title' => 'Inline article']);
    BlogComment::factory()->for($blog)->create([
        'name' => 'Inline commenter',
        'content' => 'A comment that can be edited directly.',
    ]);

    $this->get(route('projects.index'))
        ->assertOk()
        ->assertSee('Search')
        ->assertSee('Sort by')
        ->assertSee('Add project')
        ->assertSee('Save project')
        ->assertSee('Edit')
        ->assertSee('Delete')
        ->assertSee('data-bs-toggle="dialog"', false)
        ->assertSee('data-datepicker-input="create-project-published-at"', false);

    $this->get(route('blogs.index'))
        ->assertOk()
        ->assertSee('Search')
        ->assertSee('Sort by')
        ->assertSee('Add article')
        ->assertSee('Save article')
        ->assertSee('Edit')
        ->assertSee('Delete')
        ->assertSee('name="published_at"', false)
        ->assertSee('data-datepicker-input="create-blog-published-at"', false)
        ->assertSee('data-datepicker-include-time', false)
        ->assertDontSee('leave blank for draft')
        ->assertDontSee('type="time"', false);

    $this->get(route('blogs.show', $blog))
        ->assertOk()
        ->assertSee('Comments')
        ->assertSee('Save comment')
        ->assertSee('Inline commenter')
        ->assertSee('Save changes')
        ->assertSee('Delete');

    $this->get('/manage')->assertNotFound();
});

test('project and blog pages show local placeholder covers when no image is uploaded', function () {
    $portfolio = Portfolio::factory()->create(['published_at' => now()->subDay()]);
    $blog = Blog::factory()->create(['published_at' => now()->subDay()]);

    $this->get(route('projects.index'))
        ->assertOk()
        ->assertSee('project-placeholder.svg', false);
    $this->get(route('projects.show', $portfolio))
        ->assertOk()
        ->assertSee('project-placeholder.svg', false);

    $this->get(route('blogs.index'))
        ->assertOk()
        ->assertSee('blog-placeholder.svg', false);
    $this->get(route('blogs.show', $blog))
        ->assertOk()
        ->assertSee('blog-placeholder.svg', false);
});
