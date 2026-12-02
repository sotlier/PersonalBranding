<x-layout title="Blog - Ardyanto H." :socials="$socials">
    <section class="py-5">
        <div class="container py-4">
            <x-section-title title="Blog" subtitle="Notes and ideas about building, learning, and business" />

            @if (app()->environment('local', 'testing'))
                <button type="button" class="btn-solid theme-primary mb-4" data-bs-toggle="dialog" data-bs-target="#create-blog-modal">
                    <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add article
                </button>
                @include('blogs._modal', [
                    'blog' => $newBlog,
                    'categories' => $categories,
                    'action' => route('blogs.store'),
                    'httpMethod' => 'POST',
                    'formId' => 'create-blog',
                    'modalTitle' => 'Add article',
                    'submitLabel' => 'Save article',
                ])
            @endif

            <form method="GET" action="{{ route('blogs.index') }}" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="md:col-6">
                            <label for="search" class="form-label">Search articles</label>
                            <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Title, content, or category">
                        </div>
                        <div class="md:col-3">
                            <label for="sort" class="form-label">Sort by</label>
                            <select id="sort" name="sort" class="form-control">
                                <option value="published_at" @selected(($filters['sort'] ?? 'published_at') === 'published_at')>Publish date</option>
                                <option value="title" @selected(($filters['sort'] ?? '') === 'title')>Title</option>
                                <option value="created_at" @selected(($filters['sort'] ?? '') === 'created_at')>Date created</option>
                            </select>
                        </div>
                        <div class="md:col-2">
                            <label for="direction" class="form-label">Direction</label>
                            <select id="direction" name="direction" class="form-control">
                                <option value="desc" @selected(($filters['direction'] ?? 'desc') === 'desc')>Newest</option>
                                <option value="asc" @selected(($filters['direction'] ?? '') === 'asc')>Oldest / A-Z</option>
                            </select>
                        </div>
                        <div class="md:col-1 d-grid">
                            <button type="submit" class="btn-solid theme-primary">Go</button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($blogs as $blog)
                    <div class="md:col-6 xl:col-4">
                        <article class="card border-0 shadow-sm h-100">
                            <img src="{{ $blog->cover_image_path ? asset('storage/'.$blog->cover_image_path) : asset('blog-placeholder.svg') }}" class="card-img-top" alt="{{ $blog->title }}" style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column p-4">
                                @if ($blog->published_at?->lte(now()))
                                    <p class="fg-primary small fw-semibold mb-2">{{ $blog->category->name }} &middot; {{ $blog->published_at->format('F j, Y') }}</p>
                                @else
                                    <p class="fg-secondary small fw-semibold mb-2">{{ $blog->category->name }} &middot; Draft / scheduled</p>
                                @endif
                                <h2 class="h5 fw-semibold">{{ $blog->title }}</h2>
                                <p class="fg-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($blog->content, 180) }}</p>
                                <div class="d-flex flex-wrap gap-2 align-items-start">
                                    <a href="{{ route('blogs.show', $blog) }}" class="btn-outline theme-primary">Read article</a>
                                    @if (app()->environment('local', 'testing'))
                                        <button type="button" class="btn-outline theme-primary" data-bs-toggle="dialog" data-bs-target="#edit-blog-{{ $blog->id }}-modal">
                                            Edit
                                        </button>
                                        @include('blogs._modal', [
                                            'blog' => $blog,
                                            'categories' => $categories,
                                            'action' => route('blogs.update', $blog),
                                            'httpMethod' => 'PUT',
                                            'formId' => 'edit-blog-'.$blog->id,
                                            'modalTitle' => 'Edit article',
                                            'submitLabel' => 'Save changes',
                                        ])
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="alert bg-1 border text-center mb-0">No published articles match your search.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $blogs->links() }}
            </div>
        </div>
    </section>
</x-layout>
