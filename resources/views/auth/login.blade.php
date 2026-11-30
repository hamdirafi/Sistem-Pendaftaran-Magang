@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-wrapper">
    <section class="card card-elevated" aria-labelledby="login-heading">
        <div class="auth-header">
            <h1 id="login-heading">Masuk ke Portal Magang</h1>
            <p>Gunakan akun <strong>Guest</strong> untuk melamar magang atau akun <strong>Admin</strong> untuk mengelola sistem.</p>
        </div>

        <form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="form-stack" data-prevent-double-submit>
            @csrf

            <div class="field">
                <label for="email">Alamat Email</label>
                <span id="email-hint" class="field-hint">Format: nama@domain.com</span>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    spellcheck="false"
                    enterkeyhint="next"
                    required
                    aria-describedby="email-hint"
                    data-error="email-error"
                    class="{{ $errors->has('email') ? 'is-server-invalid' : '' }}"
                >
                <div id="email-error" class="error-msg {{ $errors->has('email') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('email', 'Masukkan alamat email yang valid (contoh: nama@domain.com).') }}</span>
                </div>
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        data-error="password-error"
                        class="{{ $errors->has('password') ? 'is-server-invalid' : '' }}"
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-password
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        aria-controls="password"
                        aria-describedby="toggle-password-warning"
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
                    <span id="toggle-password-warning" class="visually-hidden">Peringatan: kata sandi akan ditampilkan di layar.</span>
                </div>
                <div id="password-error" class="error-msg {{ $errors->has('password') ? 'is-visible' : '' }}">
                    <span role="img" aria-label="Error">⚠</span>
                    <span>{{ $errors->first('password', 'Kata sandi wajib diisi.') }}</span>
                </div>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <div class="role-info-box">
            <p style="margin: 0 0 0.9rem;">
                Belum punya akun pelamar?
                <a href="{{ route('register') }}" style="font-weight: 600; color: var(--brand-primary);">Daftar akun Guest</a>
            </p>

            <h2>Akun Default &amp; Hak Akses Role</h2>
            <div class="demo-accounts">
                <div class="demo-account-item">
                    <div>
                        <strong>Role Guest</strong><br>
                        <span>Melihat lowongan &amp; membuat pendaftaran magang</span><br>
                        <code>guest@magang.test</code> / <code>password</code>
                    </div>
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-demo-fill
                        data-demo-email="guest@magang.test"
                        data-demo-password="password"
                    >
                        Pakai Akun Guest
                    </button>
                </div>

                <div class="demo-account-item">
                    <div>
                        <strong>Role Admin</strong><br>
                        <span>CRUD master, lowongan, seleksi/approval &amp; laporan</span><br>
                        <code>admin@magang.test</code> / <code>password</code>
                    </div>
                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        data-demo-fill
                        data-demo-email="admin@magang.test"
                        data-demo-password="password"
                    >
                        Pakai Akun Admin
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
