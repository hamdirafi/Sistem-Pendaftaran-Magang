@extends('layouts.app')

@section('title', 'Detail Seleksi Pendaftaran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail &amp; Approval Pendaftaran</h1>
        <p class="page-subtitle">Pelamar: <strong>{{ $application->applicant_name }}</strong> untuk posisi <strong>{{ $application->vacancy->title ?? '-' }}</strong></p>
    </div>
    <a href="{{ route('admin.applications.index') }}" class="btn btn-secondary">Kembali ke Daftar Seleksi</a>
</div>

<div class="detail-layout">
    <section class="card" aria-labelledby="applicant-info-heading">
        <h2 id="applicant-info-heading" class="card-heading">Informasi Pelamar</h2>
        <dl class="detail-list">
            <div>
                <dt>Nama Lengkap</dt>
                <dd class="is-strong">{{ $application->applicant_name }}</dd>
            </div>
            <div>
                <dt>Email &amp; Telepon</dt>
                <dd>{{ $application->applicant_email }} &middot; {{ $application->phone }}</dd>
            </div>
            <div>
                <dt>Universitas &amp; Jurusan</dt>
                <dd>{{ $application->university }} — {{ $application->major }} (Semester {{ $application->semester }})</dd>
            </div>
            <div>
                <dt>Lowongan &amp; Divisi</dt>
                <dd>{{ $application->vacancy->title ?? '-' }} ({{ $application->vacancy->division->name ?? '-' }})</dd>
            </div>
            <div>
                <dt>Portofolio / CV</dt>
                <dd>
                    @if ($application->portfolio_url)
                        <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="link-strong">
                            {{ $application->portfolio_url }}
                        </a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt>Motivasi Pendaftaran</dt>
                <dd class="prose">{{ $application->motivation }}</dd>
            </div>
        </dl>
    </section>

    <section class="card" aria-labelledby="selection-form-heading">
        <h2 id="selection-form-heading" class="card-heading">Keputusan Seleksi / Approval</h2>

        <div class="status-line">
            <span class="field-hint">Status Saat Ini:</span>
            <span class="badge badge-dot {{ $application->status->badgeClass() }}">
                {{ $application->status->label() }}
            </span>
            @if ($application->reviewed_at)
                <span class="field-hint" style="flex-basis: 100%;">
                    Terakhir ditinjau oleh {{ $application->reviewer->name ?? 'Admin' }} pada {{ $application->reviewed_at->format('d M Y H:i') }}
                </span>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.applications.update-status', $application) }}" class="form-stack" data-prevent-double-submit>
            @csrf
            @method('PATCH')

            <div class="field">
                <label for="status">Ubah Status Seleksi</label>
                <select id="status" name="status" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" {{ old('status', $application->status->value) === $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="review_notes">Catatan / Alasan Seleksi</label>
                <span id="notes-hint" class="field-hint">Catatan ini akan terlihat oleh pelamar pada halaman Pendaftaran Saya.</span>
                <textarea id="review_notes" name="review_notes" aria-describedby="notes-hint">{{ old('review_notes', $application->review_notes) }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Keputusan Seleksi</button>
            </div>
        </form>
    </section>
</div>
@endsection
