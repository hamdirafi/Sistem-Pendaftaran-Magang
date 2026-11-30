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

<section class="card" style="max-width: 46rem;">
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

        <div class="field">
            <label for="division_id">Divisi Penempatan</label>
            <select id="division_id" name="division_id" required data-error="vac-div-error">
                <option value="">-- Pilih Divisi --</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" {{ (int) old('division_id', $vacancy->division_id) === $division->id ? 'selected' : '' }}>
                        {{ $division->code }} - {{ $division->name }}
                    </option>
                @endforeach
            </select>
            <div id="vac-div-error" class="error-msg">
                <span role="img" aria-label="Error">⚠</span>
                <span>Pilih divisi penempatan.</span>
            </div>
        </div>

        <div class="field">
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
            >
            <div id="vac-loc-error" class="error-msg">
                <span role="img" aria-label="Error">⚠</span>
                <span>Lokasi magang wajib diisi.</span>
            </div>
        </div>

        <div class="field">
            <label for="quota">Kuota Peserta</label>
            <input type="number" id="quota" name="quota" min="1" max="500" value="{{ old('quota', $vacancy->quota ?: 2) }}" required>
        </div>

        <div class="field">
            <label for="deadline">Batas Akhir Pendaftaran</label>
            <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $vacancy->deadline?->format('Y-m-d')) }}">
        </div>

        <div class="field">
            <label for="start_date">Tanggal Mulai Magang</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $vacancy->start_date?->format('Y-m-d')) }}">
        </div>

        <div class="field">
            <label for="end_date">Tanggal Selesai Magang</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $vacancy->end_date?->format('Y-m-d')) }}">
        </div>

        <div class="field">
            <label for="status">Status Lowongan</label>
            <select id="status" name="status" required>
                <option value="open" {{ old('status', $vacancy->status) === 'open' ? 'selected' : '' }}>Dibuka (Open)</option>
                <option value="closed" {{ old('status', $vacancy->status) === 'closed' ? 'selected' : '' }}>Ditutup (Closed)</option>
                <option value="draft" {{ old('status', $vacancy->status) === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
        </div>

        <div class="field">
            <label for="description">Deskripsi Pekerjaan</label>
            <textarea id="description" name="description" required data-error="vac-desc-error">{{ old('description', $vacancy->description) }}</textarea>
            <div id="vac-desc-error" class="error-msg">
                <span role="img" aria-label="Error">⚠</span>
                <span>Deskripsi pekerjaan wajib diisi.</span>
            </div>
        </div>

        <div class="field">
            <label for="requirements">Persyaratan &amp; Kualifikasi</label>
            <textarea id="requirements" name="requirements">{{ old('requirements', $vacancy->requirements) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $vacancy->exists ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}
        </button>
    </form>
</section>
@endsection
