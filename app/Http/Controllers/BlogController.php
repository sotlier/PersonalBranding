<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['title', 'published_at', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $viewData = [
            'blogs' => Blog::query()
                ->with('category')
                ->when(
                    ! app()->environment('local', 'testing'),
                    fn (Builder $query): Builder => $query
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now()),
                )
                ->search($filters['search'] ?? null)
                ->orderBy($filters['sort'] ?? 'published_at', $filters['direction'] ?? 'desc')
                ->orderBy('id')
                ->paginate(9)
                ->withQueryString(),
            'filters' => $filters,
            'socials' => config('personal_branding.socials'),
        ];

        if (app()->environment('local', 'testing')) {
            $viewData['newBlog'] = new Blog;
            $viewData['categories'] = Category::query()->orderBy('name')->get();
        }

        return view('blogs.index', $viewData);
    }

    public function show(Blog $blog): View
    {
        abort_unless(
            app()->environment('local', 'testing') || $blog->published_at?->lte(now()),
            404,
        );

        return view('blogs.show', [
            'blog' => $blog->load(['category', 'comments' => fn (HasMany $query) => $query->latest()]),
            'socials' => config('personal_branding.socials'),
        ]);
    }
}
