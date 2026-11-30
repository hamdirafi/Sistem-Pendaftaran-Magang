@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard Administrator</h1>
        <p class="page-subtitle">Akses penuh untuk mengelola master divisi, lowongan, seleksi/approval, dan semua laporan.</p>
    </div>
    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
        <a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary">+ Tambah Lowongan</a>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Lihat Laporan</a>
    </div>
</div>

<section class="stats-grid" aria-label="Ringkasan Statistik">
    <div class="stat-card">
        <div class="stat-label">Master Divisi</div>
        <div class="stat-value">{{ $stats['divisions'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Lowongan</div>
        <div class="stat-value">{{ $stats['vacancies'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Lowongan Aktif</div>
        <div class="stat-value">{{ $stats['open_vacancies'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Pendaftar</div>
        <div class="stat-value">{{ $stats['applications'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu Seleksi</div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Diterima</div>
        <div class="stat-value">{{ $stats['approved'] }}</div>
    </div>
</section>

<section class="card" aria-labelledby="recent-applications-heading">
    <div class="page-header">
        <div>
            <h2 id="recent-applications-heading" style="margin: 0; font-size: 1.2rem;">Pendaftaran Masuk Terbaru</h2>
            <p class="page-subtitle">Tinjau pelamar terbaru dan lakukan seleksi/approval.</p>
        </div>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary btn-sm">Kelola Semua Seleksi</a>
    </div>

    @if ($recentApplications->isEmpty())
        <p style="margin: 0; color: var(--text-secondary);">Belum ada pendaftaran masuk.</p>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Pendaftaran magang masuk terbaru</caption>
                <thead>
                    <tr>
                        <th scope="col">Pelamar</th>
                        <th scope="col">Universitas</th>
                        <th scope="col">Lowongan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentApplications as $app)
                        <tr>
                            <td>
                                <strong>{{ $app->applicant_name }}</strong><br>
                                <span class="field-hint">{{ $app->applicant_email }}</span>
                            </td>
                            <td>{{ $app->university }}</td>
                            <td>{{ $app->vacancy->title ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $app->status->badgeClass() }}">{{ $app->status->label() }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.applications.show', $app) }}" class="btn btn-secondary btn-sm">Proses Seleksi</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
