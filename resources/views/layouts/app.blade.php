<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Magang') | Sistem Pendaftaran Magang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpeg') }}">

    <script>document.documentElement.classList.add('js');</script>
    <script src="{{ asset('js/portal.js') }}" defer></script>
</head>
<body>
    <a href="#main-content" class="skip-link visually-hidden">Langsung ke konten utama</a>

    @php
        $isLoggedIn = auth()->check();
        $isAdmin = $isLoggedIn && auth()->user()->isAdmin();

        // [label, nama route, pola route aktif]
        if ($isAdmin) {
            $navItems = [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Master Divisi', 'admin.divisions.index', 'admin.divisions.*'],
                ['Master Periode', 'admin.periods.index', 'admin.periods.*'],
                ['Kelola Lowongan', 'admin.vacancies.index', 'admin.vacancies.*'],
                ['Seleksi / Approval', 'admin.applications.index', 'admin.applications.*'],
                ['Laporan', 'admin.reports.index', 'admin.reports.*'],
            ];
        } elseif ($isLoggedIn) {
            $navItems = [
                ['Lowongan Magang', 'vacancies.index', 'vacancies.*'],
                ['Buat Pendaftaran', 'applications.create', 'applications.create'],
                ['Pendaftaran Saya', 'applications.index', 'applications.index'],
            ];
        } else {
            $navItems = [
                ['Beranda', 'home', 'home'],
                ['Masuk', 'login', 'login'],
                ['Daftar Guest', 'register', 'register'],
            ];
        }
    @endphp

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand-link">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo Portal Pendaftaran Magang" class="brand-logo">
                <span>Portal Pendaftaran Magang</span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="header-panel"
            >
                <svg class="icon-open" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg class="icon-close" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6L6 18"/>
                </svg>
                <span class="visually-hidden">Buka atau tutup menu navigasi</span>
            </button>

            <div class="header-panel" id="header-panel">
                <nav class="primary-nav" aria-label="Navigasi utama">
                    @foreach ($navItems as [$label, $routeName, $pattern])
                        @php($active = request()->routeIs($pattern))
                        <a
                            href="{{ route($routeName) }}"
                            class="nav-link {{ $active ? 'is-active' : '' }}"
                            @if ($active) aria-current="page" @endif
                        >{{ $label }}</a>
                    @endforeach
                </nav>

                @auth
                    <div class="user-menu">
                        <div class="user-info">
                            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="user-meta">
                                <span class="user-name">{{ auth()->user()->name }}</span>
                                <span class="role-chip {{ $isAdmin ? 'role-chip--admin' : 'role-chip--guest' }}">
                                    {{ $isAdmin ? 'Admin' : 'Guest' }}
                                </span>
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="site-main" tabindex="-1">
        <div class="container">
            @foreach (['status', 'success'] as $flashKey)
                @if (session($flashKey))
                    <div class="alert alert-success" role="status">
                        {{ session($flashKey) }}
                    </div>
                @endif
            @endforeach

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul class="alert-list">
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
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} Sistem Pendaftaran Magang.</span>
            <span>Role akses: Guest &amp; Administrator</span>
        </div>
    </footer>
</body>
</html>
