@extends('layouts.app')

@section('title', $period->exists ? 'Edit Periode' : 'Tambah Periode')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $period->exists ? 'Edit Master Periode' : 'Tambah Master Periode' }}</h1>
        <p class="page-subtitle">Isi nama periode atau gelombang magang yang tersedia.</p>
    </div>
    <a href="{{ route('admin.periods.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<section class="card" style="max-width: 40rem;">
    <form
        method="POST"
        action="{{ $period->exists ? route('admin.periods.update', $period) : route('admin.periods.store') }}"
        class="form-stack"
        data-prevent-double-submit
    >
        @csrf
        @if ($period->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nama Periode</label>
            <span class="field-hint">Contoh: Batch 1 - 2026, Semester Ganjil 2026</span>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $period->name) }}"
                maxlength="255"
                required
                class="{{ $errors->has('name') ? 'is-server-invalid' : '' }}"
            >
            <div class="error-msg {{ $errors->has('name') ? 'is-visible' : '' }}">
                <span role="img" aria-label="Error">⚠</span>
                <span>{{ $errors->first('name', 'Nama periode wajib diisi.') }}</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
            {{ $period->exists ? 'Simpan Perubahan' : 'Simpan Periode' }}
            </button>
            <a href="{{ route('admin.periods.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection