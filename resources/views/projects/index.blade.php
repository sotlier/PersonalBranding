<x-layout title="Projects - Ardyanto H." :socials="$socials">
    <section class="py-5">
        <div class="container py-4">
            <x-section-title title="Projects" subtitle="Selected work, ideas, and things I have built" />

            @if (app()->environment('local', 'testing'))
                <button type="button" class="btn-solid theme-primary mb-4" data-bs-toggle="dialog" data-bs-target="#create-project-modal">
                    <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add project
                </button>
                @include('projects._modal', [
                    'portfolio' => $newPortfolio,
                    'technologies' => $technologies,
                    'action' => route('projects.store'),
                    'httpMethod' => 'POST',
                    'formId' => 'create-project',
                    'modalTitle' => 'Add project',
                    'submitLabel' => 'Save project',
                ])
            @endif

            <form method="GET" action="{{ route('projects.index') }}" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="md:col-5">
                            <label for="search" class="form-label">Search projects</label>
                            <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Title, description, or technology">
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
                        <div class="md:col-2 d-flex gap-2">
                            <button type="submit" class="btn-solid theme-primary flex-grow-1">Apply</button>
                            <a href="{{ route('projects.index') }}" class="btn-outline theme-secondary">Reset</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($portfolios as $portfolio)
                    <div class="md:col-6 xl:col-4">
                        <article class="card border-0 shadow-sm h-100">
                            <img src="{{ $portfolio->cover_image_path ? asset('storage/'.$portfolio->cover_image_path) : asset('project-placeholder.svg') }}" class="card-img-top" alt="{{ $portfolio->title }}" style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column p-4">
                                @if ($portfolio->published_at?->lte(now()))
                                    <p class="fg-primary small fw-semibold mb-2">{{ $portfolio->published_at->format('F Y') }}</p>
                                @else
                                    <p class="fg-secondary small fw-semibold mb-2">Draft / scheduled</p>
                                @endif
                                <h2 class="h5 fw-semibold">{{ $portfolio->title }}</h2>
                                <p class="fg-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($portfolio->description, 180) }}</p>
                                <div class="mb-3">
                                    @foreach ($portfolio->technologies as $technology)
                                        <span class="badge bg-1 fg-body border me-1 mb-1">{{ $technology->name }}</span>
                                    @endforeach
                                </div>
                                <div class="d-flex flex-wrap gap-2 align-items-start">
                                    <a href="{{ route('projects.show', $portfolio) }}" class="btn-outline theme-primary">View project</a>
                                    @if (app()->environment('local', 'testing'))
                                        <button type="button" class="btn-outline theme-primary" data-bs-toggle="dialog" data-bs-target="#edit-project-{{ $portfolio->id }}-modal">
                                            Edit
                                        </button>
                                        @include('projects._modal', [
                                            'portfolio' => $portfolio,
                                            'technologies' => $technologies,
                                            'action' => route('projects.update', $portfolio),
                                            'httpMethod' => 'PUT',
                                            'formId' => 'edit-project-'.$portfolio->id,
                                            'modalTitle' => 'Edit project',
                                            'submitLabel' => 'Save changes',
                                        ])
                                    @endif
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="alert bg-1 border text-center mb-0">No published projects match your search.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $portfolios->links() }}
            </div>
        </div>
    </section>
</x-layout>
