<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogCommentRequest;
use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;

class BlogCommentManagementController extends Controller
{
    public function store(StoreBlogCommentRequest $request, Blog $blog): RedirectResponse
    {
        $blog->comments()->create($request->safe()->only(['name', 'content']));

        return redirect()
            ->route('blogs.show', $blog)
            ->with('success', 'Comment created successfully.');
    }

    public function update(
        StoreBlogCommentRequest $request,
        Blog $blog,
        BlogComment $comment,
    ): RedirectResponse {
        $comment->update($request->safe()->only(['name', 'content']));

        return redirect()
            ->route('blogs.show', $blog)
            ->with('success', 'Comment updated successfully.');
    }

    public function destroy(Blog $blog, BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return redirect()
            ->route('blogs.show', $blog)
            ->with('success', 'Comment deleted successfully.');
    }
}
