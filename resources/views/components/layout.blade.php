@props(['title' => 'Personal Branding', 'socials' => []])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        section {
            scroll-margin-top: 5rem;
        }

        .hero-section {
            background: #14243A;
            color: #fff;
        }

        .hero-badge {
            background: #FFD482;
            border: 1px solid #8F5E01;
            color: #14243A;
        }

        .hero-tagline {
            color: rgba(255, 255, 255, 0.7);
        }

        .hero-social-link {
            color: #fff;
        }

        .btn-solid.theme-primary,
        .fg-primary {
            color: #003E8F;
        }

        .btn-solid.theme-primary {
            background-color: #003E8F;
            border-color: #003E8F;
            color: #fff;
        }

        .btn-solid.theme-primary:hover {
            background-color: #14243A;
            border-color: #14243A;
            color: #fff;
        }

        .hero-section .btn-solid.theme-secondary {
            background-color: #FFD482;
            border-color: #FFD482;
            color: #14243A;
        }

        .hero-section .btn-outline.theme-secondary {
            background-color: transparent;
            border-color: #FFD482;
            color: #FFD482;
        }

        .hero-section .btn-solid.theme-secondary:hover,
        .hero-section .btn-outline.theme-secondary:hover {
            background-color: #ADD0FF;
            border-color: #ADD0FF;
            color: #14243A;
        }

        .site-dark-surface {
            background-color: #14243A !important;
            color: #fff;
        }

        .site-dark-surface .nav-link,
        .site-dark-surface .navbar-brand {
            color: #fff;
        }

        .site-dark-surface .nav-link:hover {
            color: #FFD482;
        }

        .footer-social-link {
            color: rgba(255, 255, 255, 0.5);
        }

        .footer-social-link:hover {
            color: #fff;
        }

        .badge.theme-secondary {
            background-color: #4F3B15 !important;
            color: #FFD482 !important;
        }

        .profile-avatar {
            width: 220px;
            height: 220px;
            background: rgba(173, 208, 255, 0.15);
            border: 4px solid #ADD0FF;
        }

        .education-icon {
            width: 3.25rem;
            height: 3.25rem;
            background: #FFD482;
            color: #14243A;
        }

        .skill-progress {
            height: 0.7rem;
            background-color: #fff;
        }

        .skill-progress .progress-bar {
            background-color: #FFD482;
        }

        .project-card img {
            height: 220px;
            object-fit: cover;
        }
    </style>
</head>

<body class="bg-body min-vh-100 d-flex flex-column">
    @php($navigationLinks = [
        ['label' => 'About', 'url' => route('home').'#about'],
        ['label' => 'Skills', 'url' => route('home').'#skills'],
        ['label' => 'Projects', 'url' => route('projects.index')],
        ['label' => 'Blog', 'url' => route('blogs.index')],
        ['label' => 'Education', 'url' => route('education')],
        ['label' => 'Certificates', 'url' => route('certificates')],
        ['label' => 'Experience', 'url' => route('home').'#experience'],
        ['label' => 'Instagram', 'url' => route('home').'#instagram'],
        ['label' => 'Contact', 'url' => route('home').'#contact'],
    ])
    <nav class="navbar fixed-top shadow-sm site-dark-surface" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Ardyanto H.</a>
            <button class="btn-icon theme-secondary lg:d-none" type="button" data-bs-toggle="drawer" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-label="Open navigation">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <div class="d-none ms-auto lg:d-block">
                <ul class="navbar-nav flex-row gap-3">
                    @foreach ($navigationLinks as $link)
                        <li class="nav-item"><a class="nav-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <dialog class="drawer drawer-end" id="mainNavbar" aria-labelledby="mainNavbarTitle" data-bs-theme="dark">
                <div class="drawer-header site-dark-surface">
                    <h2 class="drawer-title fs-lg" id="mainNavbarTitle">Navigation</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close navigation"></button>
                </div>
                <div class="drawer-body site-dark-surface">
                    <ul class="navbar-nav">
                        @foreach ($navigationLinks as $link)
                            <li class="nav-item"><a class="nav-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="flex-grow-1" style="padding-top: 2rem;">
        @if (session('success'))
        <div class="container mt-4">
            <div class="alert theme-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="site-dark-surface py-4 mt-5">
        <div class="container d-flex flex-column md:flex-row justify-content-between align-items-center gap-2">
            <p class="mb-0 small">&copy; {{ date('Y') }} Ardyanto H. Built with Laravel &amp; Bootstrap.</p>
            <div class="d-flex gap-3">
                @foreach ($socials as $social)
                <a href="{{ $social['url'] }}" class="footer-social-link fs-lg" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}">
                    <i class="bi {{ $social['icon'] }}"></i>
                </a>
                @endforeach
            </div>
        </div>
    </footer>

    @vite('resources/js/app.js')
    @stack('scripts')
</body>

</html>