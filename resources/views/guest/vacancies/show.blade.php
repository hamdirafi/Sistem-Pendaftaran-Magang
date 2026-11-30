@extends('layouts.app')

@section('title', $vacancy->title)

@section('content')
<div class="page-header">
    <div>
        <span class="badge badge-info">{{ $vacancy->division->name ?? '-' }}</span>
        <h1 class="page-title" style="margin-top: 0.5rem;">{{ $vacancy->title }}</h1>
        <p class="page-subtitle">
            Lokasi: {{ $vacancy->location }} &middot; Kuota: {{ $vacancy->quota }} peserta
            @if ($vacancy->deadline)
                &middot; Batas Pendaftaran: {{ $vacancy->deadline->format('d M Y') }}
            @endif
        </p>
    </div>

    <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Kembali ke Lowongan</a>
</div>

<article class="card" style="display: grid; gap: 1.25rem;">
    <div>
        <h2 style="margin: 0 0 0.4rem; font-size: 1.1rem;">Deskripsi Program Magang</h2>
        <p style="margin: 0; white-space: pre-line;">{{ $vacancy->description }}</p>
    </div>

    @if ($vacancy->requirements)
        <div>
            <h2 style="margin: 0 0 0.4rem; font-size: 1.1rem;">Persyaratan &amp; Kualifikasi</h2>
            <p style="margin: 0; white-space: pre-line;">{{ $vacancy->requirements }}</p>
        </div>
    @endif

    @if ($vacancy->start_date || $vacancy->end_date)
        <div class="field-hint">
            Periode Magang:
            {{ $vacancy->start_date?->format('d M Y') ?? '-' }} s.d. {{ $vacancy->end_date?->format('d M Y') ?? '-' }}
        </div>
    @endif

    <div style="padding-top: 1rem; border-top: 1px solid var(--border-color);">
        @if (auth()->user()->isGuest())
            @if ($existingApplication)
                <div class="alert alert-info" style="margin-bottom: 0;">
                    Anda sudah mendaftar pada lowongan ini. Status saat ini:
                    <strong>{{ $existingApplication->status->label() }}</strong>.
                    <a href="{{ route('applications.index') }}" style="font-weight: 600; margin-inline-start: 0.5rem;">Lihat Pendaftaran Saya</a>
                </div>
            @elseif ($vacancy->isOpen())
                <a href="{{ route('applications.create', ['vacancy' => $vacancy->id]) }}" class="btn btn-primary">
                    Buat Pendaftaran Magang untuk Posisi Ini
                </a>
            @else
                <span class="badge badge-danger">Lowongan sudah ditutup</span>
            @endif
        @else
            <a href="{{ route('admin.vacancies.edit', $vacancy) }}" class="btn btn-primary">Edit Lowongan (Admin)</a>
        @endif
    </div>
</article>
@endsection
