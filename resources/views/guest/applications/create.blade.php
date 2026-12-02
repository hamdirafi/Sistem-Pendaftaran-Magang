@extends('layouts.app')

@section('title', 'Buat Pendaftaran Magang')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Form Transaksi Pendaftaran Magang</h1>
        <p class="page-subtitle">Lengkapi data akademik dan unggah CV terbaru Anda untuk melamar posisi magang.</p>
    </div>
    <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<section class="card" style="max-width: 46rem;">
    <form
        method="POST"
        action="{{ route('applications.store') }}"
        enctype="multipart/form-data"
        class="form-stack"
        data-prevent-double-submit
    >
        @csrf

        <h2 class="form-section-title">Posisi yang Dilamar</h2>

        <div class="field">
            <label for="internship_vacancy_id">Pilih Lowongan Magang</label>
            <select
                id="internship_vacancy_id"
                name="internship_vacancy_id"
                required
                class="{{ $errors->has('internship_vacancy_id') ? 'is-server-invalid' : '' }}"
            >
                <option value="">-- Pilih Lowongan --</option>
                @foreach ($vacancies as $vacancy)
                    <option value="{{ $vacancy->id }}" {{ old('internship_vacancy_id', $selectedVacancyId) == $vacancy->id ? 'selected' : '' }}>
                        {{ $vacancy->title }} ({{ $vacancy->division->name ?? '-' }} {{ $vacancy->period ? '- ' . $vacancy->period->name : '' }})
                    </option>
                @endforeach
            </select>
            <div class="error-msg {{ $errors->has('internship_vacancy_id') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('internship_vacancy_id', 'Lowongan wajib dipilih.') }}</span>
            </div>
        </div>

        <h2 class="form-section-title">Data Akademik &amp; Kontak</h2>

        <div class="form-grid">
            <div class="field field-full">
                <label for="institution_id">Asal Institusi / Kampus</label>
                <select
                    id="institution_id"
                    name="institution_id"
                    required
                    class="{{ $errors->has('institution_id') ? 'is-server-invalid' : '' }}"
                >
                    <option value="">-- Pilih Institusi --</option>
                    @foreach ($institutions as $institution)
                        <option value="{{ $institution->id }}" {{ old('institution_id') == $institution->id ? 'selected' : '' }}>
                            {{ $institution->name }}
                        </option>
                    @endforeach
                </select>
                <div class="error-msg {{ $errors->has('institution_id') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('institution_id', 'Institusi wajib dipilih.') }}</span>
                </div>
            </div>

            <div class="field field-full">
                <label for="major">Jurusan / Program Studi</label>
                <span class="field-hint">Contoh: Teknik Informatika, Sistem Informasi</span>
                <input
                    type="text"
                    id="major"
                    name="major"
                    value="{{ old('major') }}"
                    maxlength="255"
                    required
                    class="{{ $errors->has('major') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('major') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('major', 'Jurusan wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="semester">Semester Saat Ini</label>
                <input
                    type="number"
                    id="semester"
                    name="semester"
                    value="{{ old('semester') }}"
                    min="1"
                    max="14"
                    inputmode="numeric"
                    required
                    class="{{ $errors->has('semester') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('semester') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('semester', 'Semester wajib diisi (1-14).') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="phone">Nomor WhatsApp Aktif</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    maxlength="20"
                    inputmode="tel"
                    autocomplete="tel"
                    placeholder="081234567890"
                    required
                    class="{{ $errors->has('phone') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('phone') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('phone', 'Nomor WhatsApp wajib diisi.') }}</span>
                </div>
            </div>
        </div>

        <h2 class="form-section-title">Berkas Pendukung</h2>

        <div class="field">
            <label for="cv_file">Upload CV (Format PDF, Maks. 2MB)</label>
            <input
                type="file"
                id="cv_file"
                name="cv_file"
                accept=".pdf"
                required
                class="{{ $errors->has('cv_file') ? 'is-server-invalid' : '' }}"
            >
            <div class="error-msg {{ $errors->has('cv_file') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('cv_file', 'File CV PDF wajib diunggah.') }}</span>
            </div>
        </div>

        <div class="field">
            <label for="notes">Catatan Tambahan / Link Portofolio (Opsional)</label>
            <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Kirim Pendaftaran</button>
            <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
