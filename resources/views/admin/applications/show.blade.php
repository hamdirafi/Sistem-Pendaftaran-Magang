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

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(21rem, 1fr)); gap: 1.5rem; align-items: start;">
    <section class="card" aria-labelledby="applicant-info-heading">
        <h2 id="applicant-info-heading" style="margin: 0 0 1rem; font-size: 1.15rem;">Informasi Pelamar</h2>
        <dl style="display: grid; gap: 0.75rem; margin: 0;">
            <div>
                <dt class="field-hint">Nama Lengkap</dt>
                <dd style="margin: 0; font-weight: 600;">{{ $application->applicant_name }}</dd>
            </div>
            <div>
                <dt class="field-hint">Email &amp; Telepon</dt>
                <dd style="margin: 0;">{{ $application->applicant_email }} &middot; {{ $application->phone }}</dd>
            </div>
            <div>
                <dt class="field-hint">Universitas &amp; Jurusan</dt>
                <dd style="margin: 0;">{{ $application->university }} — {{ $application->major }} (Semester {{ $application->semester }})</dd>
            </div>
            <div>
                <dt class="field-hint">Lowongan &amp; Divisi</dt>
                <dd style="margin: 0;">{{ $application->vacancy->title ?? '-' }} ({{ $application->vacancy->division->name ?? '-' }})</dd>
            </div>
            <div>
                <dt class="field-hint">Portofolio / CV</dt>
                <dd style="margin: 0;">
                    @if ($application->portfolio_url)
                        <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener noreferrer" style="color: var(--brand-primary); font-weight: 600;">
                            {{ $application->portfolio_url }}
                        </a>
                    @else
                        -
                    @endif
                </dd>
            </div>
            <div>
                <dt class="field-hint">Motivasi Pendaftaran</dt>
                <dd style="margin: 0.2rem 0 0; white-space: pre-line;">{{ $application->motivation }}</dd>
            </div>
        </dl>
    </section>

    <section class="card" aria-labelledby="selection-form-heading">
        <h2 id="selection-form-heading" style="margin: 0 0 1rem; font-size: 1.15rem;">Keputusan Seleksi / Approval</h2>

        <div style="margin-bottom: 1.15rem;">
            <span class="field-hint">Status Saat Ini:</span>
            <span class="badge {{ $application->status->badgeClass() }}" style="margin-inline-start: 0.35rem;">
                {{ $application->status->label() }}
            </span>
            @if ($application->reviewed_at)
                <div class="field-hint" style="margin-top: 0.35rem;">
                    Terakhir ditinjau oleh {{ $application->reviewer->name ?? 'Admin' }} pada {{ $application->reviewed_at->format('d M Y H:i') }}
                </div>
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

            <button type="submit" class="btn btn-primary">Simpan Keputusan Seleksi</button>
        </form>
    </section>
</div>
@endsection
