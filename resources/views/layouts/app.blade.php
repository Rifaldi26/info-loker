<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - Magnolia Request Board</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">
@php $u = auth()->user(); @endphp
<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-brand" href="{{ route('home') }}"><i class="bi bi-fire me-1"></i>Magnolia Request Board</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home', 'vacancies.*') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Cari Lowongan</a></li>
                @if($u?->role === 'applicant')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('applicant.*') ? 'active fw-semibold' : '' }}" href="{{ route('applicant.applications') }}">Lamaran Saya</a></li>
                @elseif($u?->role === 'company')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('company.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('company.vacancies.*', 'company.applications.*') ? 'active fw-semibold' : '' }}" href="{{ route('company.vacancies.index') }}">Kelola Lowongan</a></li>
                @elseif($u?->role === 'admin')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.companies') ? 'active fw-semibold' : '' }}" href="{{ route('admin.companies') }}">Perusahaan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.vacancies') ? 'active fw-semibold' : '' }}" href="{{ route('admin.vacancies') }}">Lowongan</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button id="themeToggle" class="btn btn-outline-secondary btn-sm" type="button" title="Ganti tema"><i class="bi bi-moon-stars"></i></button>
                @auth
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i>{{ Str::limit($u->name, 18) }}</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-body-secondary">{{ ucfirst(['applicant' => 'pelamar', 'company' => 'perusahaan', 'admin' => 'admin'][$u->role]) }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-brand">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if(session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show shadow-sm" data-autohide role="alert">
                <i class="bi bi-{{ $type === 'success' ? 'check-circle' : 'exclamation-triangle' }} me-2"></i>{{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @yield('content')
</main>

<footer class="border-top py-3 text-center small text-body-secondary bg-body">
    &copy; {{ date('Y') }} Magnolia Request Board &middot; Papan request para penyihir modern &middot; Projek Akhir Pemrograman Web 2 &middot; Universitas Pamulang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
