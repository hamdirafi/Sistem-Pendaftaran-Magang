@extends('layouts.app')

@section('title', $vacancy->title)

@section('content')
<div class="page-header">
    <div>
        <span class="badge badge-info">{{ $vacancy->division->name ?? '-' }}</span>
        <h1 class="page-title" style="margin-top: 0.6rem;">{{ $vacancy->title }}</h1>
    </div>

    <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Kembali ke Lowongan</a>
</div>

<article class="card card-stack">
    <dl class="info-tiles">
        <div class="info-tile">
            <dt>Lokasi</dt>
            <dd>{{ $vacancy->location }}</dd>
        </div>
        <div class="info-tile">
            <dt>Kuota</dt>
            <dd>{{ $vacancy->quota }} peserta</dd>
        </div>
        @if ($vacancy->deadline)
            <div class="info-tile">
                <dt>Batas Pendaftaran</dt>
                <dd>{{ $vacancy->deadline->format('d M Y') }}</dd>
            </div>
        @endif
        @if ($vacancy->start_date || $vacancy->end_date)
            <div class="info-tile">
                <dt>Periode Magang</dt>
                <dd>{{ $vacancy->start_date?->format('d M Y') ?? '-' }} s.d. {{ $vacancy->end_date?->format('d M Y') ?? '-' }}</dd>
            </div>
        @endif
    </dl>

    <div>
        <h2 class="card-heading">Deskripsi Program Magang</h2>
        <p class="prose">{{ $vacancy->description }}</p>
    </div>

    @if ($vacancy->requirements)
        <div>
            <h2 class="card-heading">Persyaratan &amp; Kualifikasi</h2>
            <p class="prose">{{ $vacancy->requirements }}</p>
        </div>
    @endif

    <div class="card-divider">
        @if (auth()->user()->isGuest())
            @if ($existingApplication)
                <div class="alert alert-info" style="margin-bottom: 0;">
                    Anda sudah mendaftar pada lowongan ini. Status saat ini:
                    <strong>{{ $existingApplication->status->label() }}</strong>.
                    <a href="{{ route('applications.index') }}" class="link-strong" style="margin-inline-start: 0.5rem;">Lihat Pendaftaran Saya</a>
                </div>
            @elseif ($vacancy->isOpen())
                <a href="{{ route('applications.create', ['vacancy' => $vacancy->id]) }}" class="btn btn-primary">
                    Buat Pendaftaran Magang untuk Posisi Ini
                </a>
            @else
                <span class="badge badge-danger badge-dot">Lowongan sudah ditutup</span>
            @endif
        @else
            <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="btn btn-primary">Edit Lowongan (Admin)</a>
        @endif
    </div>
</article>
@endsection
