<?php

use App\Models\Blog;
use App\Models\BlogComment;

test('comments can be created, updated, and deleted directly on an article without login', function () {
    $blog = Blog::factory()->create();

    $this->post(route('blogs.comments.store', $blog), [
        'name' => 'Jamie Reader',
        'content' => 'A helpful comment about the article.',
    ])
        ->assertRedirect(route('blogs.show', $blog))
        ->assertSessionHas('success', 'Comment created successfully.');

    $comment = BlogComment::query()->where('name', 'Jamie Reader')->firstOrFail();
    $this->assertDatabaseHas('blog_comments', [
        'id' => $comment->id,
        'blog_id' => $blog->id,
        'content' => 'A helpful comment about the article.',
    ]);

    $this->get(route('blogs.show', $blog))
        ->assertOk()
        ->assertSee($comment->content)
        ->assertSee('Save comment')
        ->assertSee('data-bs-target="#edit-blog-comment-'.$comment->id.'-modal"', false)
        ->assertSee('data-bs-target="#delete-blog-comment-'.$comment->id.'-modal"', false)
        ->assertSee('id="edit-blog-comment-'.$comment->id.'-modal"', false)
        ->assertSee('Are you sure you want to delete the comment from <strong>Jamie Reader</strong>?', false)
        ->assertSee('Save changes')
        ->assertSee('Delete comment')
        ->assertDontSee('onsubmit="return confirm', false);

    $this->put(route('blogs.comments.update', [$blog, $comment]), [
        'name' => 'Jamie Updated',
        'content' => 'Updated comment text.',
    ])
        ->assertRedirect(route('blogs.show', $blog))
        ->assertSessionHas('success', 'Comment updated successfully.');

    $this->assertDatabaseHas('blog_comments', [
        'id' => $comment->id,
        'blog_id' => $blog->id,
        'name' => 'Jamie Updated',
        'content' => 'Updated comment text.',
    ]);

    $this->delete(route('blogs.comments.destroy', [$blog, $comment]))
        ->assertRedirect(route('blogs.show', $blog))
        ->assertSessionHas('success', 'Comment deleted successfully.');

    $this->assertDatabaseMissing('blog_comments', ['id' => $comment->id]);
});

test('comment forms reject missing required values', function () {
    $blog = Blog::factory()->create();

    $this->followingRedirects()
        ->from(route('blogs.show', $blog))
        ->post(route('blogs.comments.store', $blog), [
            '_comment_form_id' => 'create-blog-comment',
            'name' => '',
            'content' => '',
        ])
        ->assertOk()
        ->assertSee('is-invalid', false)
        ->assertSee('The name field is required.')
        ->assertSee('The content field is required.');

    $this->assertDatabaseCount('blog_comments', 0);
});

test('edit comment dialog reopens with validation errors', function () {
    $blog = Blog::factory()->create();
    $comment = BlogComment::factory()->for($blog)->create();
    $formId = 'edit-blog-comment-'.$comment->id;

    $this->followingRedirects()
        ->from(route('blogs.show', $blog))
        ->put(route('blogs.comments.update', [$blog, $comment]), [
            '_comment_form_id' => $formId,
            'name' => '',
            'content' => '',
        ])
        ->assertOk()
        ->assertSee('id="'.$formId.'-modal"', false)
        ->assertSee('data-bs-show-on-load="true"', false)
        ->assertSee('The name field is required.')
        ->assertSee('The content field is required.');
});

test('nested comment routes cannot update or delete a comment from another article', function () {
    $blog = Blog::factory()->create();
    $otherBlog = Blog::factory()->create();
    $comment = BlogComment::factory()->for($blog)->create([
        'name' => 'Original Reader',
        'content' => 'Original content.',
    ]);

    $this->put(route('blogs.comments.update', [$otherBlog, $comment]), [
        'name' => 'Changed Reader',
        'content' => 'Changed content.',
    ])->assertNotFound();

    $this->delete(route('blogs.comments.destroy', [$otherBlog, $comment]))
        ->assertNotFound();

    $this->assertDatabaseHas('blog_comments', [
        'id' => $comment->id,
        'blog_id' => $blog->id,
        'name' => 'Original Reader',
        'content' => 'Original content.',
    ]);
});
