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

<section class="card mb-lg" aria-label="Pencarian dan filter lowongan">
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

            <div class="filter-bar-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </search>
</section>

@if ($vacancies->isEmpty())
    <div class="card">
        <div class="empty-state">
            <strong>Lowongan tidak ditemukan</strong>
            <p>Tidak ada lowongan magang yang sesuai dengan pencarian Anda.</p>
            <a href="{{ route('vacancies.index') }}" class="btn btn-secondary btn-sm">Reset Pencarian</a>
        </div>
    </div>
@else
    <div class="cards-grid">
        @foreach ($vacancies as $vacancy)
            @php($hasApplied = in_array($vacancy->id, $appliedVacancyIds, true))
            <article class="card vacancy-card">
                <div class="vacancy-card__body">
                    <div class="vacancy-card__top">
                        <span class="badge badge-info">{{ $vacancy->division->name ?? '-' }}</span>
                        @if ($hasApplied)
                            <span class="badge badge-success badge-dot">Sudah Dilamar</span>
                        @endif
                    </div>

                    <h2 class="vacancy-card__title">{{ $vacancy->title }}</h2>
                    <p class="vacancy-card__excerpt">
                        {{ \Illuminate\Support\Str::limit($vacancy->description, 130) }}
                    </p>

                    <dl class="meta-list">
                        <div>
                            <dt>Lokasi</dt>
                            <dd>{{ $vacancy->location }}</dd>
                        </div>
                        <div>
                            <dt>Kuota</dt>
                            <dd>{{ $vacancy->quota }} orang</dd>
                        </div>
                        @if ($vacancy->deadline)
                            <div>
                                <dt>Batas Daftar</dt>
                                <dd>{{ $vacancy->deadline->format('d M Y') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <div class="vacancy-card__footer">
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
