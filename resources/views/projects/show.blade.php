<x-layout :title="$portfolio->title.' - Projects'" :socials="$socials">
    <section class="py-5">
        <div class="container py-4">
            <a href="{{ route('projects.index') }}" class="btn-link px-0 mb-3">&larr; Back to projects</a>
            <article class="card border-0 shadow-sm">
                <img src="{{ $portfolio->cover_image_path ? asset('storage/'.$portfolio->cover_image_path) : asset('project-placeholder.svg') }}" class="card-img-top" alt="{{ $portfolio->title }}" style="max-height: 480px; object-fit: cover;">
                <div class="card-body p-4 lg:p-5">
                    @if ($portfolio->published_at?->lte(now()))
                        <p class="fg-primary fw-semibold">{{ $portfolio->published_at->format('F j, Y') }}</p>
                    @else
                        <p class="fg-secondary fw-semibold">Draft</p>
                    @endif
                    <h1 class="fs-2xl fw-bold">{{ $portfolio->title }}</h1>
                    <div class="d-flex flex-wrap gap-2 my-3">
                        @foreach ($portfolio->technologies as $technology)
                            <span class="badge bg-1 fg-body border">{{ $technology->name }}</span>
                        @endforeach
                    </div>
                    <div class="fg-secondary" style="white-space: pre-line;">{{ $portfolio->description }}</div>
                </div>
            </article>
        </div>
    </section>
</x-layout>
