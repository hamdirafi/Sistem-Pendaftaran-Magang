@extends('layouts.app')

@section('title', $vacancy->exists ? 'Edit Lowongan' : 'Tambah Lowongan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $vacancy->exists ? 'Edit Lowongan Magang' : 'Tambah Lowongan Magang' }}</h1>
        <p class="page-subtitle">Tentukan divisi, kuota, jadwal, serta deskripsi lowongan magang.</p>
    </div>
    <a href="{{ route('admin.vacancies.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<section class="card" style="max-width: 50rem;">
    <form
        method="POST"
        action="{{ $vacancy->exists ? route('admin.vacancies.update', $vacancy) : route('admin.vacancies.store') }}"
        class="form-stack"
        data-prevent-double-submit
    >
        @csrf
        @if ($vacancy->exists)
            @method('PUT')
        @endif

        <h2 class="form-section-title">Informasi Utama</h2>

        <div class="form-grid">
            <div class="field">
                <label for="division_id">Divisi Penempatan</label>
                <select
                    id="division_id"
                    name="division_id"
                    required
                    data-error="vac-div-error"
                    class="{{ $errors->has('division_id') ? 'is-server-invalid' : '' }}"
                >
                    <option value="">-- Pilih Divisi --</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" {{ (int) old('division_id', $vacancy->division_id) === $division->id ? 'selected' : '' }}>
                            {{ $division->code }} - {{ $division->name }}
                        </option>
                    @endforeach
                </select>
                <div id="vac-div-error" class="error-msg {{ $errors->has('division_id') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('division_id', 'Pilih divisi penempatan.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="status">Status Lowongan</label>
                <select
                    id="status"
                    name="status"
                    required
                    class="{{ $errors->has('status') ? 'is-server-invalid' : '' }}"
                >
                    <option value="open" {{ old('status', $vacancy->status) === 'open' ? 'selected' : '' }}>Dibuka (Open)</option>
                    <option value="closed" {{ old('status', $vacancy->status) === 'closed' ? 'selected' : '' }}>Ditutup (Closed)</option>
                    <option value="draft" {{ old('status', $vacancy->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <div class="error-msg {{ $errors->has('status') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('status', 'Pilih status lowongan.') }}</span>
                </div>
            </div>

            <div class="field field-full">
                <label for="title">Judul Lowongan</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $vacancy->title) }}"
                    maxlength="160"
                    required
                    data-error="vac-title-error"
                    class="{{ $errors->has('title') ? 'is-server-invalid' : '' }}"
                >
                <div id="vac-title-error" class="error-msg {{ $errors->has('title') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('title', 'Judul lowongan wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="location">Lokasi Magang</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $vacancy->location ?: 'Kantor Pusat / Hybrid') }}"
                    required
                    data-error="vac-loc-error"
                    class="{{ $errors->has('location') ? 'is-server-invalid' : '' }}"
                >
                <div id="vac-loc-error" class="error-msg {{ $errors->has('location') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('location', 'Lokasi magang wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="quota">Kuota Peserta</label>
                <input
                    type="number"
                    id="quota"
                    name="quota"
                    min="1"
                    max="500"
                    inputmode="numeric"
                    value="{{ old('quota', $vacancy->quota ?: 2) }}"
                    required
                    data-error="vac-quota-error"
                    class="{{ $errors->has('quota') ? 'is-server-invalid' : '' }}"
                >
                <div id="vac-quota-error" class="error-msg {{ $errors->has('quota') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('quota', 'Kuota harus antara 1 sampai 500.') }}</span>
                </div>
            </div>
        </div>

        <h2 class="form-section-title">Jadwal</h2>

        <div class="form-grid">
            <div class="field field-full">
                <label for="deadline">Batas Akhir Pendaftaran</label>
                <input
                    type="date"
                    id="deadline"
                    name="deadline"
                    value="{{ old('deadline', $vacancy->deadline?->format('Y-m-d')) }}"
                    class="{{ $errors->has('deadline') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('deadline') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('deadline', 'Tanggal batas pendaftaran tidak valid.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="start_date">Tanggal Mulai Magang</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ old('start_date', $vacancy->start_date?->format('Y-m-d')) }}"
                    class="{{ $errors->has('start_date') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('start_date') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('start_date', 'Tanggal mulai tidak valid.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="end_date">Tanggal Selesai Magang</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ old('end_date', $vacancy->end_date?->format('Y-m-d')) }}"
                    class="{{ $errors->has('end_date') ? 'is-server-invalid' : '' }}"
                >
                <div class="error-msg {{ $errors->has('end_date') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('end_date', 'Tanggal selesai tidak valid.') }}</span>
                </div>
            </div>
        </div>

        <h2 class="form-section-title">Detail Pekerjaan</h2>

        <div class="field">
            <label for="description">Deskripsi Pekerjaan</label>
            <textarea
                id="description"
                name="description"
                required
                data-error="vac-desc-error"
                class="{{ $errors->has('description') ? 'is-server-invalid' : '' }}"
            >{{ old('description', $vacancy->description) }}</textarea>
            <div id="vac-desc-error" class="error-msg {{ $errors->has('description') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('description', 'Deskripsi pekerjaan wajib diisi.') }}</span>
            </div>
        </div>

        <div class="field">
            <label for="requirements">Persyaratan &amp; Kualifikasi</label>
            <textarea id="requirements" name="requirements">{{ old('requirements', $vacancy->requirements) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                {{ $vacancy->exists ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}
            </button>
            <a href="{{ route('admin.vacancies.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
