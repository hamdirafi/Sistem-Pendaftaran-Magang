@extends('layouts.app')

@section('title', $division->exists ? 'Edit Divisi' : 'Tambah Divisi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $division->exists ? 'Edit Master Divisi' : 'Tambah Master Divisi' }}</h1>
        <p class="page-subtitle">Isi informasi divisi yang akan digunakan pada data lowongan magang.</p>
    </div>
    <a href="{{ route('admin.divisions.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<section class="card" style="max-width: 40rem;">
    <form
        method="POST"
        action="{{ $division->exists ? route('admin.divisions.update', $division) : route('admin.divisions.store') }}"
        class="form-stack"
        data-prevent-double-submit
    >
        @csrf
        @if ($division->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="code">Kode Divisi</label>
            <span id="code-hint" class="field-hint">Contoh: IT-DEV, HRD, MKT</span>
            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code', $division->code) }}"
                maxlength="20"
                required
                aria-describedby="code-hint"
                data-error="code-error"
                class="{{ $errors->has('code') ? 'is-server-invalid' : '' }}"
            >
            <div id="code-error" class="error-msg {{ $errors->has('code') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('code', 'Kode divisi wajib diisi.') }}</span>
            </div>
        </div>

        <div class="field">
            <label for="name">Nama Divisi</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $division->name) }}"
                maxlength="120"
                required
                data-error="div-name-error"
                class="{{ $errors->has('name') ? 'is-server-invalid' : '' }}"
            >
            <div id="div-name-error" class="error-msg {{ $errors->has('name') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('name', 'Nama divisi wajib diisi.') }}</span>
            </div>
        </div>

        <div class="field">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description">{{ old('description', $division->description) }}</textarea>
        </div>

        <div class="checkbox-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $division->is_active) ? 'checked' : '' }}>
            <label for="is_active">Divisi aktif menerima peserta magang</label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
            {{ $division->exists ? 'Simpan Perubahan' : 'Simpan Divisi' }}
            </button>
            <a href="{{ route('admin.divisions.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection
