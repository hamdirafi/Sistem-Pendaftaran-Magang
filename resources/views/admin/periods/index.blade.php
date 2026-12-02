@extends('layouts.app')

@section('title', 'Master Periode')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Master Data Periode Magang</h1>
        <p class="page-subtitle">Kelola periode atau gelombang magang yang tersedia untuk lowongan.</p>
    </div>
    <a href="{{ route('admin.periods.create') }}" class="btn btn-primary">+ Tambah Periode</a>
</div>

<section class="card">
    @if ($periods->isEmpty())
        <div class="empty-state">
            <strong>Belum ada periode</strong>
            <p>Belum ada data periode.</p>
            <a href="{{ route('admin.periods.create') }}" class="btn btn-primary btn-sm">+ Tambah Periode</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="data-table">
                <caption class="visually-hidden">Daftar master periode magang</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama Periode</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr>
                            <td data-label="ID" class="num">{{ $period->id }}</td>
                            <td data-label="Nama Periode"><strong>{{ $period->name }}</strong></td>
                            <td data-label="Aksi">
                                <div class="table-actions">
                                    <a href="{{ route('admin.periods.edit', $period) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.periods.destroy', $period) }}" data-confirm="Hapus periode ini?">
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
            {{ $periods->links() }}
        </div>
    @endif
</section>
@endsection
