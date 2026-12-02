<x-layout title="Certificates - Ardyanto H." :socials="$socials">
    <section class="py-5">
        <div class="container py-4">
            <x-section-title title="Certificates" subtitle="Course certificates and achievements" />
            <div class="row g-4">
                @foreach ($certificates as $certificate)
                    @php($pdfUrl = asset($certificate['file']))
                    <div class="lg:col-6">
                        <article class="card border-0 shadow-sm h-100">
                            <img
                                src="{{ asset($certificate['preview']) }}"
                                class="card-img-top"
                                alt="{{ $certificate['title'] }} certificate preview">
                            <div class="card-body p-4">
                                <p class="fg-primary fw-semibold mb-1">{{ $certificate['issuer'] }} &middot; {{ $certificate['issued_at'] }}</p>
                                <h3 class="h5 fw-semibold">{{ $certificate['title'] }}</h3>
                                <p class="fg-secondary">{{ $certificate['description'] }}</p>
                                <a href="{{ $pdfUrl }}" class="btn-solid theme-primary" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>View full certificate
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('education') }}" class="btn-outline theme-primary me-2">Back to Education</a>
                <a href="{{ route('home') }}" class="btn-solid theme-primary">Back to Home</a>
            </div>
        </div>
    </section>
</x-layout>
