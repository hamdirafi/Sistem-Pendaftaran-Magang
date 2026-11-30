@extends('layouts.app')

@section('title', 'Buat Pendaftaran Magang')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat Pendaftaran Magang</h1>
        <p class="page-subtitle">Lengkapi data diri dan motivasi Anda untuk melamar pada lowongan magang aktif.</p>
    </div>
    <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Lihat Lowongan</a>
</div>

<section class="card" style="max-width: 46rem;">
    @if ($vacancies->isEmpty())
        <p style="margin: 0; color: var(--text-secondary);">Belum ada lowongan magang yang sedang dibuka saat ini.</p>
    @else
        <form method="POST" action="{{ route('applications.store') }}" class="form-stack" data-prevent-double-submit>
            @csrf

            <div class="field">
                <label for="internship_vacancy_id">Pilih Lowongan Magang</label>
                <select
                    id="internship_vacancy_id"
                    name="internship_vacancy_id"
                    required
                    data-error="vacancy-error"
                    class="{{ $errors->has('internship_vacancy_id') ? 'is-server-invalid' : '' }}"
                >
                    <option value="">-- Pilih Lowongan --</option>
                    @foreach ($vacancies as $vacancy)
                        <option
                            value="{{ $vacancy->id }}"
                            {{ (int) old('internship_vacancy_id', $selectedVacancyId) === $vacancy->id ? 'selected' : '' }}
                        >
                            {{ $vacancy->title }} ({{ $vacancy->division->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                <div id="vacancy-error" class="error-msg {{ $errors->has('internship_vacancy_id') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('internship_vacancy_id', 'Pilih salah satu lowongan magang.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="applicant_name">Nama Lengkap Pelamar</label>
                <input
                    type="text"
                    id="applicant_name"
                    name="applicant_name"
                    value="{{ old('applicant_name', $user->name) }}"
                    autocomplete="name"
                    required
                    data-error="applicant-name-error"
                    class="{{ $errors->has('applicant_name') ? 'is-server-invalid' : '' }}"
                >
                <div id="applicant-name-error" class="error-msg {{ $errors->has('applicant_name') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('applicant_name', 'Nama lengkap pelamar wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="applicant_email">Email Pelamar</label>
                <input
                    type="email"
                    id="applicant_email"
                    name="applicant_email"
                    value="{{ old('applicant_email', $user->email) }}"
                    autocomplete="email"
                    spellcheck="false"
                    required
                    data-error="applicant-email-error"
                    class="{{ $errors->has('applicant_email') ? 'is-server-invalid' : '' }}"
                >
                <div id="applicant-email-error" class="error-msg {{ $errors->has('applicant_email') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('applicant_email', 'Masukkan email pelamar yang valid.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="phone">Nomor Telepon / WhatsApp</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    autocomplete="tel"
                    inputmode="tel"
                    required
                    data-error="phone-error"
                    class="{{ $errors->has('phone') ? 'is-server-invalid' : '' }}"
                >
                <div id="phone-error" class="error-msg {{ $errors->has('phone') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('phone', 'Nomor telepon/WhatsApp wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="university">Asal Universitas / Sekolah / Instansi</label>
                <input
                    type="text"
                    id="university"
                    name="university"
                    value="{{ old('university') }}"
                    required
                    data-error="university-error"
                    class="{{ $errors->has('university') ? 'is-server-invalid' : '' }}"
                >
                <div id="university-error" class="error-msg {{ $errors->has('university') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('university', 'Asal universitas/instansi wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="major">Program Studi / Jurusan</label>
                <input
                    type="text"
                    id="major"
                    name="major"
                    value="{{ old('major') }}"
                    required
                    data-error="major-error"
                    class="{{ $errors->has('major') ? 'is-server-invalid' : '' }}"
                >
                <div id="major-error" class="error-msg {{ $errors->has('major') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('major', 'Program studi/jurusan wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="semester">Semester Saat Ini</label>
                <input
                    type="number"
                    id="semester"
                    name="semester"
                    min="1"
                    max="14"
                    value="{{ old('semester', 6) }}"
                    required
                    data-error="semester-error"
                    class="{{ $errors->has('semester') ? 'is-server-invalid' : '' }}"
                >
                <div id="semester-error" class="error-msg {{ $errors->has('semester') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('semester', 'Masukkan semester antara 1 sampai 14.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="portfolio_url">Tautan Portofolio / CV (Opsional)</label>
                <span id="portfolio-hint" class="field-hint">Contoh: https://github.com/username atau link Google Drive</span>
                <input
                    type="url"
                    id="portfolio_url"
                    name="portfolio_url"
                    value="{{ old('portfolio_url') }}"
                    spellcheck="false"
                    aria-describedby="portfolio-hint"
                    data-error="portfolio-error"
                    class="{{ $errors->has('portfolio_url') ? 'is-server-invalid' : '' }}"
                >
                <div id="portfolio-error" class="error-msg {{ $errors->has('portfolio_url') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('portfolio_url', 'URL harus diawali http:// atau https://.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="motivation">Motivasi &amp; Rencana Kontribusi</label>
                <span id="motivation-hint" class="field-hint">Minimal 20 karakter. Jelaskan minat dan keahlian Anda.</span>
                <textarea
                    id="motivation"
                    name="motivation"
                    minlength="20"
                    required
                    aria-describedby="motivation-hint"
                    data-error="motivation-error"
                    class="{{ $errors->has('motivation') ? 'is-server-invalid' : '' }}"
                >{{ old('motivation') }}</textarea>
                <div id="motivation-error" class="error-msg {{ $errors->has('motivation') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('motivation', 'Motivasi wajib diisi minimal 20 karakter.') }}</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pendaftaran Magang</button>
        </form>
    @endif
</section>
@endsection
