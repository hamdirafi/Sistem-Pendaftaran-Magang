<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Magang') | Sistem Pendaftaran Magang</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">
    <script src="{{ asset('js/portal.js') }}" defer></script>
</head>
<body>
    <a href="#main-content" class="skip-link visually-hidden">Langsung ke konten utama</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-link">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Portal Pendaftaran Magang" style="height: 36px; width: auto; border-radius: 6px; object-fit: contain;">
                <span>Portal Pendaftaran Magang</span>
            </a>

            <nav class="primary-nav" aria-label="Navigasi utama">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.divisions.index') }}" class="nav-link {{ request()->routeIs('admin.divisions.*') ? 'is-active' : '' }}">Master Divisi</a>
                        <a href="{{ route('admin.vacancies.index') }}" class="nav-link {{ request()->routeIs('admin.vacancies.*') ? 'is-active' : '' }}">Kelola Lowongan</a>
                        <a href="{{ route('admin.applications.index') }}" class="nav-link {{ request()->routeIs('admin.applications.*') ? 'is-active' : '' }}">Seleksi / Approval</a>
                        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">Laporan</a>
                    @else
                        <a href="{{ route('vacancies.index') }}" class="nav-link {{ request()->routeIs('vacancies.*') ? 'is-active' : '' }}">Lowongan Magang</a>
                        <a href="{{ route('applications.create') }}" class="nav-link {{ request()->routeIs('applications.create') ? 'is-active' : '' }}">Buat Pendaftaran</a>
                        <a href="{{ route('applications.index') }}" class="nav-link {{ request()->routeIs('applications.index') ? 'is-active' : '' }}">Pendaftaran Saya</a>
                    @endif
                @else
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'is-active' : '' }}">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'is-active' : '' }}">Daftar Guest</a>
                @endauth
            </nav>

            @auth
                <div class="user-menu">
                    <span class="role-chip {{ auth()->user()->isAdmin() ? 'role-chip--admin' : 'role-chip--guest' }}">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Guest' }}
                    </span>
                    <span class="field-hint">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main id="main-content" class="site-main" tabindex="-1">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul style="margin: 0.4rem 0 0; padding-inline-start: 1.2rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} Sistem Pendaftaran Magang. Role akses: Guest &amp; Administrator.
        </div>
    </footer>
</body>
</html>
