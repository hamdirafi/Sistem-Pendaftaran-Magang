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
        <div class="empty-state">
            <strong>Belum ada pendaftaran</strong>
            <p>Anda belum memiliki pendaftaran magang.</p>
            <a href="{{ route('vacancies.index') }}" class="btn btn-primary btn-sm">Lihat Lowongan Aktif</a>
        </div>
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
                            <td data-label="Lowongan"><strong>{{ $app->vacancy->title ?? '-' }}</strong></td>
                            <td data-label="Divisi">{{ $app->vacancy->division->name ?? '-' }}</td>
                            <td data-label="Universitas">{{ $app->university }} <span class="field-hint">{{ $app->major }}</span></td>
                            <td data-label="Tanggal Daftar">{{ $app->created_at?->format('d M Y H:i') }}</td>
                            <td data-label="Status">
                                <span class="badge badge-dot {{ $app->status->badgeClass() }}">
                                    {{ $app->status->label() }}
                                </span>
                            </td>
                            <td data-label="Catatan Seleksi">{{ $app->review_notes ?: '-' }}</td>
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
