<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Models\Blog;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;

class BlogManagementController extends Controller
{
    public function store(StoreBlogRequest $request, PublicImageStorage $imageStorage): RedirectResponse
    {
        Blog::query()->create([
            ...$request->safe()->only(['category_id', 'title', 'content', 'published_at']),
            'cover_image_path' => $request->file('cover_image')
                ? $imageStorage->store($request->file('cover_image'), 'blog-covers')
                : null,
        ]);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog article created successfully.');
    }

    public function update(
        StoreBlogRequest $request,
        Blog $blog,
        PublicImageStorage $imageStorage,
    ): RedirectResponse {
        $previousCoverImagePath = $blog->cover_image_path;
        $newCoverImagePath = $request->file('cover_image')
            ? $imageStorage->store($request->file('cover_image'), 'blog-covers')
            : null;

        $blog->update([
            ...$request->safe()->only(['category_id', 'title', 'content', 'published_at']),
            ...($newCoverImagePath ? ['cover_image_path' => $newCoverImagePath] : []),
        ]);

        if ($newCoverImagePath && $previousCoverImagePath) {
            $imageStorage->delete($previousCoverImagePath);
        }

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog article updated successfully.');
    }

    public function destroy(Blog $blog, PublicImageStorage $imageStorage): RedirectResponse
    {
        $imageStorage->delete($blog->cover_image_path);
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog article deleted successfully.');
    }
}
