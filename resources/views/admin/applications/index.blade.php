@extends('layouts.app')

@section('title', 'Seleksi & Approval Pendaftaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Seleksi &amp; Approval Pendaftaran</h1>
        <p class="page-subtitle">Tinjau berkas pelamar dan tetapkan status seleksi (Menunggu, Sedang Diseleksi, Diterima, atau Ditolak).</p>
    </div>
</div>

<section class="card mb-lg" aria-label="Filter pendaftaran">
    <search>
        <form method="GET" action="{{ route('admin.applications.index') }}" class="filter-bar">
            <div class="field">
                <label for="status">Status Seleksi</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" {{ $statusFilter === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="vacancy_id">Lowongan</label>
                <select id="vacancy_id" name="vacancy_id">
                    <option value="">Semua Lowongan</option>
                    @foreach ($vacancies as $vacancy)
                        <option value="{{ $vacancy->id }}" {{ $selectedVacancyId === $vacancy->id ? 'selected' : '' }}>
                            {{ $vacancy->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-bar-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </search>
</section>

<section class="card">
    @if ($applications->isEmpty())
        <div class="empty-state">
            <strong>Tidak ada data</strong>
            <p>Belum ada pendaftaran yang cocok dengan filter.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Daftar pendaftaran magang untuk diseleksi admin</caption>
                <thead>
                    <tr>
                        <th scope="col">Pelamar</th>
                        <th scope="col">Asal Kampus / Jurusan</th>
                        <th scope="col">Lowongan</th>
                        <th scope="col">Tanggal Daftar</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td data-label="Pelamar">
                                <strong>{{ $app->applicant_name }}</strong><br>
                                <span class="field-hint">{{ $app->applicant_email }} &middot; {{ $app->phone }}</span>
                            </td>
                            <td data-label="Asal Kampus / Jurusan">
                                {{ $app->university }}<br>
                                <span class="field-hint">{{ $app->major }} (Sem. {{ $app->semester }})</span>
                            </td>
                            <td data-label="Lowongan">
                                <strong>{{ $app->vacancy->title ?? '-' }}</strong><br>
                                <span class="field-hint">{{ $app->vacancy->division->name ?? '-' }}</span>
                            </td>
                            <td data-label="Tanggal Daftar">{{ $app->created_at?->format('d M Y') }}</td>
                            <td data-label="Status">
                                <span class="badge badge-dot {{ $app->status->badgeClass() }}">
                                    {{ $app->status->label() }}
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <a href="{{ route('admin.applications.show', $app) }}" class="btn btn-primary btn-sm">Detail &amp; Approval</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $applications->links() }}
        </div>
    @endif
</section>
@endsection
