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
        <p style="margin: 0; color: var(--text-secondary);">Belum ada data master divisi.</p>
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
                            <td><code>{{ $division->code }}</code></td>
                            <td>
                                <strong>{{ $division->name }}</strong>
                                @if ($division->description)
                                    <div class="field-hint">{{ $division->description }}</div>
                                @endif
                            </td>
                            <td>{{ $division->vacancies_count }}</td>
                            <td>
                                <span class="badge {{ $division->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $division->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.divisions.edit', $division) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.divisions.destroy', $division) }}">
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
            {{ $divisions->links() }}
        </div>
    @endif
</section>
@endsection
