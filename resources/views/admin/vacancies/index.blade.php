@extends('layouts.app')

@section('title', 'Kelola Lowongan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola Lowongan Magang</h1>
        <p class="page-subtitle">Buat, ubah, buka/tutup, atau hapus lowongan magang.</p>
    </div>
    <a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary">+ Tambah Lowongan</a>
</div>

<section class="card">
    @if ($vacancies->isEmpty())
        <div class="empty-state">
            <strong>Belum ada lowongan</strong>
            <p>Belum ada lowongan magang.</p>
            <a href="{{ route('admin.vacancies.create') }}" class="btn btn-primary btn-sm">+ Tambah Lowongan</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Daftar lowongan magang yang dikelola admin</caption>
                <thead>
                    <tr>
                        <th scope="col">Judul Lowongan</th>
                        <th scope="col">Divisi</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Pendaftar</th>
                        <th scope="col">Batas Daftar</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vacancies as $vacancy)
                        <tr>
                            <td data-label="Judul Lowongan">
                                <strong>{{ $vacancy->title }}</strong>
                                <div class="field-hint">{{ $vacancy->location }}</div>
                            </td>
                            <td data-label="Divisi">{{ $vacancy->division->name ?? '-' }}</td>
                            <td data-label="Kuota" class="num">{{ $vacancy->quota }}</td>
                            <td data-label="Pendaftar" class="num">{{ $vacancy->applications_count }}</td>
                            <td data-label="Batas Daftar">{{ $vacancy->deadline?->format('d M Y') ?? '-' }}</td>
                            <td data-label="Status">
                                @if ($vacancy->status === 'open')
                                    <span class="badge badge-dot badge-success">Dibuka</span>
                                @elseif ($vacancy->status === 'closed')
                                    <span class="badge badge-dot badge-danger">Ditutup</span>
                                @else
                                    <span class="badge badge-dot badge-neutral">Draft</span>
                                @endif
                            </td>
                            <td data-label="Aksi">
                                <div class="table-actions">
                                    <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.vacancies.destroy', $vacancy) }}" data-confirm="Hapus lowongan {{ $vacancy->title }}? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $vacancies->links() }}
        </div>
    @endif
</section>
@endsection
