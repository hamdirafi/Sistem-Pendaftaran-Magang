@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@if (! empty($needsMigration))
    <div class="alert alert-danger" role="alert">
        <strong>Database belum dimigrasi:</strong> Tabel <code>internship_vacancies</code> / <code>divisions</code> belum tersedia.
        Silakan jalankan <code>php artisan migrate --seed</code> di terminal proyek Anda sebelum masuk atau mendaftar.
    </div>
@endif

<section class="card card-elevated" style="margin-bottom: 1.75rem;">
    <div class="page-header" style="margin-bottom: 0;">
        <div style="max-width: 42rem;">
            <h1 class="page-title">Sistem Pendaftaran Magang</h1>
            <p class="page-subtitle">
                Temukan lowongan magang aktif sesuai bidang Anda dan kirimkan pendaftaran secara daring.
            </p>
            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.25rem;">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Buka Dashboard Admin</a>
                    @else
                        <a href="{{ route('vacancies.index') }}" class="btn btn-primary">Lihat Semua Lowongan</a>
                        <a href="{{ route('applications.create') }}" class="btn btn-secondary">Buat Pendaftaran Magang</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Portal</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary">Daftar Akun Guest</a>
                @endauth
            </div>
        </div>

        <div class="stats-grid" style="min-width: 17rem; margin-bottom: 0;">
            <div class="stat-card">
                <div class="stat-label">Lowongan Aktif</div>
                <div class="stat-value">{{ $openCount }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Divisi Aktif</div>
                <div class="stat-value">{{ $divisionCount }}</div>
            </div>
        </div>
    </div>
</section>

<section aria-labelledby="latest-vacancies-heading">
    <div class="page-header">
        <div>
            <h2 id="latest-vacancies-heading" style="margin: 0; font-size: 1.25rem;">Lowongan Magang Terbaru</h2>
            <p class="page-subtitle">Masuk sebagai Guest untuk melihat detail lengkap dan mengajukan pendaftaran.</p>
        </div>
    </div>

    @if ($vacancies->isEmpty())
        <div class="card">
            <p style="margin: 0; color: var(--text-secondary);">Belum ada lowongan magang yang dibuka saat ini.</p>
        </div>
    @else
        <div class="cards-grid">
            @foreach ($vacancies as $vacancy)
                <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                    <div>
                        <span class="badge badge-info">{{ $vacancy->division->name ?? 'Umum' }}</span>
                        <h3 style="margin: 0.65rem 0 0.4rem; font-size: 1.1rem;">{{ $vacancy->title }}</h3>
                        <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                            {{ \Illuminate\Support\Str::limit($vacancy->description, 120) }}
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">
                        <span class="field-hint">Kuota: {{ $vacancy->quota }} peserta</span>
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
