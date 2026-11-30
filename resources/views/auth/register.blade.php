@extends('layouts.app')

@section('title', 'Daftar Akun Guest')

@section('content')
<div class="auth-wrapper">
    <section class="card card-elevated" aria-labelledby="register-heading">
        <div class="auth-header">
            <h1 id="register-heading">Daftar Akun Guest</h1>
            <p>Buat akun pelamar untuk melihat lowongan dan mengajukan pendaftaran magang.</p>
        </div>

        <form id="register-form" method="POST" action="{{ route('register.store') }}" class="form-stack" data-prevent-double-submit>
            @csrf

            <div class="field">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    enterkeyhint="next"
                    required
                    data-error="name-error"
                    class="{{ $errors->has('name') ? 'is-server-invalid' : '' }}"
                >
                <div id="name-error" class="error-msg {{ $errors->has('name') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('name', 'Nama lengkap wajib diisi.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="email">Alamat Email</label>
                <span id="reg-email-hint" class="field-hint">Gunakan email aktif untuk informasi hasil seleksi.</span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    spellcheck="false"
                    enterkeyhint="next"
                    required
                    aria-describedby="reg-email-hint"
                    data-error="reg-email-error"
                    class="{{ $errors->has('email') ? 'is-server-invalid' : '' }}"
                >
                <div id="reg-email-error" class="error-msg {{ $errors->has('email') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('email', 'Masukkan alamat email yang valid.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <span id="reg-password-hint" class="field-hint">Minimal 8 karakter.</span>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        enterkeyhint="next"
                        required
                        aria-describedby="reg-password-hint"
                        data-error="reg-password-error"
                        class="{{ $errors->has('password') ? 'is-server-invalid' : '' }}"
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-password
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        aria-controls="password"
                        aria-describedby="reg-toggle-warning"
                    >
                        <svg data-icon-show aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg data-icon-hide hidden aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                    <span id="reg-toggle-warning" class="visually-hidden">Peringatan: kata sandi akan ditampilkan di layar.</span>
                </div>
                <div id="reg-password-error" class="error-msg {{ $errors->has('password') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('password', 'Kata sandi minimal 8 karakter.') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    enterkeyhint="done"
                    required
                    data-error="reg-confirm-error"
                >
                <div id="reg-confirm-error" class="error-msg">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>Ulangi kata sandi Anda (minimal 8 karakter).</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Buat Akun Guest</button>
        </form>

        <div class="role-info-box">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="font-weight: 600; color: var(--brand-primary);">Masuk di sini</a>
        </div>
    </section>
</div>
@endsection
