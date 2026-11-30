@extends('layouts.app')

@section('title', 'Lowongan Magang')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Lowongan Magang</h1>
        <p class="page-subtitle">Telusuri lowongan aktif dan buat pendaftaran magang sesuai minat Anda.</p>
    </div>
    @if (auth()->user()->isGuest())
        <a href="{{ route('applications.create') }}" class="btn btn-primary">+ Buat Pendaftaran Magang</a>
    @endif
</div>

<section class="card" style="margin-bottom: 1.5rem;">
    <search>
        <form method="GET" action="{{ route('vacancies.index') }}" class="filter-bar">
            <div class="field">
                <label for="q">Cari Lowongan</label>
                <input type="search" id="q" name="q" value="{{ $search }}" placeholder="Judul, lokasi, atau deskripsi..." spellcheck="false">
            </div>

            <div class="field">
                <label for="division_id">Filter Divisi</label>
                <select id="division_id" name="division_id">
                    <option value="">Semua Divisi</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" {{ $selectedDivisionId === $division->id ? 'selected' : '' }}>
                            {{ $division->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </search>
</section>

@if ($vacancies->isEmpty())
    <div class="card">
        <p style="margin: 0; color: var(--text-secondary);">Tidak ada lowongan magang yang sesuai dengan pencarian Anda.</p>
    </div>
@else
    <div class="cards-grid">
        @foreach ($vacancies as $vacancy)
            @php($hasApplied = in_array($vacancy->id, $appliedVacancyIds, true))
            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                <div>
                    <div style="display: flex; justify-content: space-between; gap: 0.5rem; align-items: center;">
                        <span class="badge badge-info">{{ $vacancy->division->name ?? '-' }}</span>
                        @if ($hasApplied)
                            <span class="badge badge-success">Sudah Dilamar</span>
                        @endif
                    </div>

                    <h2 style="margin: 0.7rem 0 0.4rem; font-size: 1.15rem;">{{ $vacancy->title }}</h2>
                    <p style="margin: 0 0 0.75rem; color: var(--text-secondary); font-size: 0.92rem;">
                        {{ \Illuminate\Support\Str::limit($vacancy->description, 130) }}
                    </p>

                    <div class="field-hint">
                        Lokasi: {{ $vacancy->location }} &middot; Kuota: {{ $vacancy->quota }} orang
                        @if ($vacancy->deadline)
                            <br>Batas daftar: {{ $vacancy->deadline->format('d M Y') }}
                        @endif
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('vacancies.show', $vacancy) }}" class="btn btn-secondary btn-sm">Detail</a>
                    @if (auth()->user()->isGuest() && ! $hasApplied)
                        <a href="{{ route('applications.create', ['vacancy' => $vacancy->id]) }}" class="btn btn-primary btn-sm">Daftar Sekarang</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $vacancies->links() }}
    </div>
@endif
@endsection
