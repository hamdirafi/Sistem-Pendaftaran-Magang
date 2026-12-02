@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@if (! empty($needsMigration))
    <div class="alert alert-danger" role="alert">
        <strong>Database belum dimigrasi:</strong> Tabel <code>internship_vacancies</code> / <code>divisions</code> belum tersedia.
        Silakan jalankan <code>php artisan migrate --seed</code> di terminal proyek Anda sebelum masuk atau mendaftar.
    </div>
@endif

<section class="hero" aria-labelledby="hero-heading">
    <div>
        <span class="hero-eyebrow">Program Magang</span>
        <h1 id="hero-heading" class="hero-title">Sistem Pendaftaran Magang</h1>
        <p class="hero-text">
            Temukan lowongan magang aktif sesuai bidang Anda dan kirimkan pendaftaran secara daring.
        </p>
        <div class="hero-actions">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Buka Dashboard Admin</a>
                @else
                    <a href="{{ route('vacancies.index') }}" class="btn btn-light">Lihat Semua Lowongan</a>
                    <a href="{{ route('applications.create') }}" class="btn btn-outline-light">Buat Pendaftaran Magang</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-light">Masuk ke Portal</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light">Daftar Akun Guest</a>
            @endauth
        </div>
    </div>

    <dl class="hero-stats">
        <div class="hero-stat">
            <dt>Lowongan Aktif</dt>
            <dd>{{ $openCount }}</dd>
        </div>
        <div class="hero-stat">
            <dt>Divisi Aktif</dt>
            <dd>{{ $divisionCount }}</dd>
        </div>
    </dl>
</section>

<section aria-labelledby="latest-vacancies-heading">
    <div class="section-head">
        <div>
            <h2 id="latest-vacancies-heading" class="section-title">Lowongan Magang Terbaru</h2>
            <p class="page-subtitle">Masuk sebagai Guest untuk melihat detail lengkap dan mengajukan pendaftaran.</p>
        </div>
    </div>

    @if ($vacancies->isEmpty())
        <div class="card">
            <div class="empty-state">
                <strong>Belum ada lowongan</strong>
                <p>Belum ada lowongan magang yang dibuka saat ini.</p>
            </div>
        </div>
    @else
        <div class="cards-grid">
            @foreach ($vacancies as $vacancy)
                <article class="card vacancy-card">
                    <div class="vacancy-card__body">
                        <div class="vacancy-card__top">
                            <span class="badge badge-info">{{ $vacancy->division->name ?? 'Umum' }}</span>
                        </div>
                        <h3 class="vacancy-card__title">{{ $vacancy->title }}</h3>
                        <p class="vacancy-card__excerpt">
                            {{ \Illuminate\Support\Str::limit($vacancy->description, 120) }}
                        </p>
                    </div>
                    <div class="vacancy-card__footer">
                        <span class="field-hint">Kuota: <strong>{{ $vacancy->quota }}</strong> peserta</span>
                        @auth
                            <a href="{{ route('vacancies.show', $vacancy) }}" class="btn btn-secondary btn-sm">Lihat Detail</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Masuk untuk Melamar</a>
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
