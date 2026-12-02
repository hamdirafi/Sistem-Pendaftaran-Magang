@extends('layouts.app')

@section('title', 'Laporan Pendaftaran Magang')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Semua Laporan Pendaftaran Magang</h1>
        <p class="page-subtitle">Rekapitulasi menyeluruh berdasarkan status seleksi, lowongan, divisi, dan daftar pelamar.</p>
    </div>
    <div class="actions no-print">
        <a href="{{ route('admin.reports.export') }}" class="btn btn-primary">Unduh CSV</a>
        <button type="button" class="btn btn-secondary" data-print-page>Cetak Laporan</button>
    </div>
</div>

<section class="stats-grid" aria-label="Ringkasan Status Pendaftaran">
    <div class="stat-card">
        <div class="stat-label">Total Pendaftar</div>
        <div class="stat-value">{{ $summary['total_applications'] }}</div>
    </div>
    <div class="stat-card stat-card--warning">
        <div class="stat-label">Menunggu Review</div>
        <div class="stat-value">{{ $summary['pending'] }}</div>
    </div>
    <div class="stat-card stat-card--info">
        <div class="stat-label">Sedang Diseleksi</div>
        <div class="stat-value">{{ $summary['reviewing'] }}</div>
    </div>
    <div class="stat-card stat-card--success">
        <div class="stat-label">Diterima (Approved)</div>
        <div class="stat-value">{{ $summary['approved'] }}</div>
    </div>
    <div class="stat-card stat-card--danger">
        <div class="stat-label">Ditolak</div>
        <div class="stat-value">{{ $summary['rejected'] }}</div>
    </div>
</section>

<section class="card mb-lg" aria-labelledby="report-division-heading">
    <h2 id="report-division-heading" class="card-heading">Laporan per Divisi</h2>
    <div class="table-responsive">
        <table class="data-table">
            <caption class="visually-hidden">Rekapitulasi lowongan dan pelamar per divisi</caption>
            <thead>
                <tr>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Divisi</th>
                    <th scope="col">Total Lowongan</th>
                    <th scope="col">Lowongan Aktif</th>
                    <th scope="col">Total Pendaftar</th>
                    <th scope="col">Diterima</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($byDivision as $division)
                    <tr>
                        <td data-label="Kode"><code>{{ $division->code }}</code></td>
                        <td data-label="Nama Divisi"><strong>{{ $division->name }}</strong></td>
                        <td data-label="Total Lowongan" class="num">{{ $division->vacancies_count }}</td>
                        <td data-label="Lowongan Aktif" class="num">{{ $division->open_vacancies_count }}</td>
                        <td data-label="Total Pendaftar" class="num">{{ $division->total_applications }}</td>
                        <td data-label="Diterima" class="num">{{ $division->approved_applications }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-cell">Belum ada data divisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card mb-lg" aria-labelledby="report-vacancy-heading">
    <h2 id="report-vacancy-heading" class="card-heading">Laporan per Lowongan</h2>
    <div class="table-responsive">
        <table class="data-table">
            <caption class="visually-hidden">Rekapitulasi pendaftar berdasarkan lowongan magang</caption>
            <thead>
                <tr>
                    <th scope="col">Lowongan</th>
                    <th scope="col">Divisi</th>
                    <th scope="col">Kuota</th>
                    <th scope="col">Total Pendaftar</th>
                    <th scope="col">Menunggu</th>
                    <th scope="col">Diterima</th>
                    <th scope="col">Ditolak</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($byVacancy as $vacancy)
                    <tr>
                        <td data-label="Lowongan"><strong>{{ $vacancy->title }}</strong></td>
                        <td data-label="Divisi">{{ $vacancy->division->name ?? '-' }}</td>
                        <td data-label="Kuota" class="num">{{ $vacancy->quota }}</td>
                        <td data-label="Total Pendaftar" class="num">{{ $vacancy->applications_count }}</td>
                        <td data-label="Menunggu" class="num">{{ $vacancy->pending_count }}</td>
                        <td data-label="Diterima" class="num">{{ $vacancy->approved_count }}</td>
                        <td data-label="Ditolak" class="num">{{ $vacancy->rejected_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-cell">Belum ada data lowongan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="card" aria-labelledby="report-all-apps-heading">
    <h2 id="report-all-apps-heading" class="card-heading">Laporan Detail Seluruh Pendaftaran</h2>
    <div class="table-responsive">
        <table class="data-table">
            <caption class="visually-hidden">Daftar detail seluruh pendaftaran magang</caption>
            <thead>
                <tr>
                    <th scope="col">Pelamar</th>
                    <th scope="col">Kampus &amp; Jurusan</th>
                    <th scope="col">Lowongan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Reviewer</th>
                    <th scope="col">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($applications as $app)
                    <tr>
                        <td data-label="Pelamar">
                            <strong>{{ $app->applicant_name }}</strong><br>
                            <span class="field-hint">{{ $app->applicant_email }}</span>
                        </td>
                        <td data-label="Kampus & Jurusan">{{ $app->university }} ({{ $app->major }})</td>
                        <td data-label="Lowongan">{{ $app->vacancy->title ?? '-' }}</td>
                        <td data-label="Status"><span class="badge badge-dot {{ $app->status->badgeClass() }}">{{ $app->status->label() }}</span></td>
                        <td data-label="Reviewer">{{ $app->reviewer->name ?? '-' }}</td>
                        <td data-label="Tanggal Daftar">{{ $app->created_at?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-cell">Belum ada data pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
