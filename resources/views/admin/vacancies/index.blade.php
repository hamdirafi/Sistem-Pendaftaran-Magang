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
        <p style="margin: 0; color: var(--text-secondary);">Belum ada lowongan magang.</p>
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
                            <td>
                                <strong>{{ $vacancy->title }}</strong>
                                <div class="field-hint">{{ $vacancy->location }}</div>
                            </td>
                            <td>{{ $vacancy->division->name ?? '-' }}</td>
                            <td>{{ $vacancy->quota }}</td>
                            <td>{{ $vacancy->applications_count }}</td>
                            <td>{{ $vacancy->deadline?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if ($vacancy->status === 'open')
                                    <span class="badge badge-success">Dibuka</span>
                                @elseif ($vacancy->status === 'closed')
                                    <span class="badge badge-danger">Ditutup</span>
                                @else
                                    <span class="badge badge-neutral">Draft</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.vacancies.destroy', $vacancy) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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
