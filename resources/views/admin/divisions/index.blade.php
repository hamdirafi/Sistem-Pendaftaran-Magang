@extends('layouts.app')

@section('title', 'Master Divisi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Master Data Divisi</h1>
        <p class="page-subtitle">Kelola daftar divisi/unit kerja untuk penempatan lowongan magang.</p>
    </div>
    <a href="{{ route('admin.divisions.create') }}" class="btn btn-primary">+ Tambah Divisi</a>
</div>

<section class="card">
    @if ($divisions->isEmpty())
        <div class="empty-state">
            <strong>Belum ada divisi</strong>
            <p>Belum ada data master divisi.</p>
            <a href="{{ route('admin.divisions.create') }}" class="btn btn-primary btn-sm">+ Tambah Divisi</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Daftar master divisi</caption>
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Divisi</th>
                        <th scope="col">Jumlah Lowongan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($divisions as $division)
                        <tr>
                            <td data-label="Kode"><code>{{ $division->code }}</code></td>
                            <td data-label="Nama Divisi">
                                <strong>{{ $division->name }}</strong>
                                @if ($division->description)
                                    <div class="field-hint">{{ $division->description }}</div>
                                @endif
                            </td>
                            <td data-label="Jumlah Lowongan" class="num">{{ $division->vacancies_count }}</td>
                            <td data-label="Status">
                                <span class="badge badge-dot {{ $division->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $division->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <div class="table-actions">
                                    <a href="{{ route('admin.divisions.edit', $division) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.divisions.destroy', $division) }}" data-confirm="Hapus divisi {{ $division->name }}? Tindakan ini tidak dapat dibatalkan.">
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
            {{ $divisions->links() }}
        </div>
    @endif
</section>
@endsection
