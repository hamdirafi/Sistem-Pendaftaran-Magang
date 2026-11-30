@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Riwayat Pendaftaran Magang Saya</h1>
        <p class="page-subtitle">Pantau status seleksi pendaftaran magang yang telah Anda ajukan.</p>
    </div>
    <a href="{{ route('applications.create') }}" class="btn btn-primary">+ Buat Pendaftaran Baru</a>
</div>

<section class="card">
    @if ($applications->isEmpty())
        <p style="margin: 0; color: var(--text-secondary);">
            Anda belum memiliki pendaftaran magang.
            <a href="{{ route('vacancies.index') }}" style="font-weight: 600; color: var(--brand-primary);">Lihat lowongan aktif</a>
        </p>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Daftar pendaftaran magang milik Anda</caption>
                <thead>
                    <tr>
                        <th scope="col">Lowongan</th>
                        <th scope="col">Divisi</th>
                        <th scope="col">Universitas</th>
                        <th scope="col">Tanggal Daftar</th>
                        <th scope="col">Status</th>
                        <th scope="col">Catatan Seleksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($applications as $app)
                        <tr>
                            <td><strong>{{ $app->vacancy->title ?? '-' }}</strong></td>
                            <td>{{ $app->vacancy->division->name ?? '-' }}</td>
                            <td>{{ $app->university }} ({{ $app->major }})</td>
                            <td>{{ $app->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $app->status->badgeClass() }}">
                                    {{ $app->status->label() }}
                                </span>
                            </td>
                            <td>{{ $app->review_notes ?: '-' }}</td>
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
