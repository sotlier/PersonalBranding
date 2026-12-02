<x-layout :title="$blog->title.' - Blog'" :socials="$socials">
    <section class="py-5">
        <div class="container py-4">
            <a href="{{ route('blogs.index') }}" class="btn-link px-0 mb-3">&larr; Back to blog</a>
            <article class="card border-0 shadow-sm">
                <img src="{{ $blog->cover_image_path ? asset('storage/'.$blog->cover_image_path) : asset('blog-placeholder.svg') }}" class="card-img-top" alt="{{ $blog->title }}" style="max-height: 480px; object-fit: cover;">
                <div class="card-body p-4 lg:p-5">
                    @if ($blog->published_at?->lte(now()))
                        <p class="fg-primary fw-semibold">{{ $blog->category->name }} &middot; {{ $blog->published_at->format('F j, Y') }}</p>
                    @else
                        <p class="fg-secondary fw-semibold">{{ $blog->category->name }} &middot; Draft</p>
                    @endif
                    <h1 class="fs-2xl fw-bold mb-4">{{ $blog->title }}</h1>
                    <div class="fg-secondary" style="white-space: pre-line;">{{ $blog->content }}</div>
                </div>
            </article>

            <section class="mt-5">
                <h2 class="h4 fw-bold mb-3">Comments ({{ $blog->comments->count() }})</h2>
                @if (app()->environment('local', 'testing'))
                    @php($createFormId = 'create-blog-comment')
                    @php($creatingComment = old('_comment_form_id') === $createFormId)
                    <form action="{{ route('blogs.comments.store', $blog) }}" method="POST" class="card border-0 shadow-sm mb-4">
                        @csrf
                        <input type="hidden" name="_comment_form_id" value="{{ $createFormId }}">
                        <div class="card-body">
                            <h3 class="h6 fw-semibold">Add comment</h3>
                            <div class="mb-3">
                                <label for="{{ $createFormId }}-name" class="form-label">Name</label>
                                <input id="{{ $createFormId }}-name" name="name" value="{{ $creatingComment ? old('name') : '' }}" class="form-control @if ($creatingComment) @error('name') is-invalid @enderror @endif" required maxlength="255">
                                @if ($creatingComment)
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="mb-3">
                                <label for="{{ $createFormId }}-content" class="form-label">Comment</label>
                                <textarea id="{{ $createFormId }}-content" name="content" rows="3" maxlength="10000" class="form-control @if ($creatingComment) @error('content') is-invalid @enderror @endif" required>{{ $creatingComment ? old('content') : '' }}</textarea>
                                @if ($creatingComment)
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <button type="submit" class="btn-solid theme-primary">Save comment</button>
                        </div>
                    </form>
                @endif
                <div class="row g-3">
                    @forelse ($blog->comments as $comment)
                        <div class="col-12">
                            <article class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <h3 class="h6 fw-semibold">{{ $comment->name }}</h3>
                                            <time class="small fg-secondary">{{ $comment->created_at->format('F j, Y') }}</time>
                                        </div>
                                        @if (app()->environment('local', 'testing'))
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn-outline theme-primary" data-bs-toggle="dialog" data-bs-target="#edit-blog-comment-{{ $comment->id }}-modal" aria-label="Edit comment by {{ $comment->name }}">Edit</button>
                                                <button type="button" class="btn-outline theme-danger" data-bs-toggle="dialog" data-bs-target="#delete-blog-comment-{{ $comment->id }}-modal" aria-label="Delete comment by {{ $comment->name }}">Delete</button>
                                            </div>
                                        @endif
                                    </div>
                                    <p class="fg-secondary mb-0">{{ $comment->content }}</p>
                                    @if (app()->environment('local', 'testing'))
                                        @php($commentFormId = 'edit-blog-comment-'.$comment->id)
                                        @php($editingComment = old('_comment_form_id') === $commentFormId)
                                        @php($editModalId = $commentFormId.'-modal')
                                        @php($deleteModalId = 'delete-blog-comment-'.$comment->id.'-modal')
                                        <dialog class="dialog dialog-lg" id="{{ $editModalId }}" aria-labelledby="{{ $editModalId }}-title" @if ($errors->any() && $editingComment) data-bs-show-on-load="true" @endif>
                                            <form id="{{ $commentFormId }}" action="{{ route('blogs.comments.update', [$blog, $comment]) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="_comment_form_id" value="{{ $commentFormId }}">
                                            </form>
                                            <div class="dialog-header">
                                                <h2 class="dialog-title fs-lg" id="{{ $editModalId }}-title">Edit comment</h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                                            </div>
                                            <div class="dialog-body">
                                                <div class="mb-3">
                                                    <label for="{{ $commentFormId }}-name" class="form-label">Name</label>
                                                    <input form="{{ $commentFormId }}" id="{{ $commentFormId }}-name" name="name" value="{{ $editingComment ? old('name') : $comment->name }}" class="form-control @if ($editingComment) @error('name') is-invalid @enderror @endif" required maxlength="255">
                                                    @if ($editingComment)
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label for="{{ $commentFormId }}-content" class="form-label">Comment</label>
                                                    <textarea form="{{ $commentFormId }}" id="{{ $commentFormId }}-content" name="content" rows="3" maxlength="10000" class="form-control @if ($editingComment) @error('content') is-invalid @enderror @endif" required>{{ $editingComment ? old('content') : $comment->content }}</textarea>
                                                    @if ($editingComment)
                                                        @error('content')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="dialog-footer justify-content-end">
                                                <button type="button" class="btn-outline theme-secondary" data-bs-dismiss="dialog">Cancel</button>
                                                <button type="submit" form="{{ $commentFormId }}" class="btn-solid theme-primary">Save changes</button>
                                            </div>
                                        </dialog>
                                        <dialog class="dialog" id="{{ $deleteModalId }}" aria-labelledby="{{ $deleteModalId }}-title">
                                            <div class="dialog-header">
                                                <h2 class="dialog-title fs-lg" id="{{ $deleteModalId }}-title">Delete comment</h2>
                                                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
                                            </div>
                                            <div class="dialog-body">
                                                <p>Are you sure you want to delete the comment from <strong>{{ $comment->name }}</strong>?</p>
                                            </div>
                                            <div class="dialog-footer justify-content-end">
                                                <button type="button" class="btn-outline theme-secondary" data-bs-dismiss="dialog">Cancel</button>
                                                <form action="{{ route('blogs.comments.destroy', [$blog, $comment]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-outline theme-danger">Delete comment</button>
                                                </form>
                                            </div>
                                        </dialog>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="fg-secondary">No comments yet.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
</x-layout>
