@extends('layouts.app')

@section('content')

<style>
    :root {
        --primary-blue: #1b3a57;
        --primary-blue-hover: #162c42;
        --bg-light: #f2f4f7;
        --text-dark: #1f2d3d;
        --danger-soft: #b02a37;
        --success-soft: #198754;
    }

    body {
        background-color: var(--bg-light);
    }

    .system-title {
        color: var(--primary-blue);
        font-weight: 600;
        letter-spacing: 0.4px;
    }

    .register-card {
        border-radius: 10px;
    }

    .btn-custom {
        background-color: var(--primary-blue);
        color: #ffffff;
        font-weight: 500;
        border-radius: 6px;
        padding: 10px 0;
        transition: 0.2s ease-in-out;
    }

    .btn-custom:hover {
        background-color: var(--primary-blue-hover);
        color: #ffffff;
    }

    .link-blue {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 500;
    }

    .link-blue:hover {
        text-decoration: underline;
        color: var(--primary-blue-hover);
    }

    .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 0.1rem rgba(27, 58, 87, 0.15);
    }

    .password-rules {
        list-style: none;
        padding-left: 0;
        margin-top: 10px;
        font-size: 0.85rem;
    }

    .password-rules li {
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s ease;
    }

    .rule-invalid {
        color: var(--danger-soft);
    }

    .rule-valid {
        color: var(--success-soft);
    }
</style>

<div class="container-fluid" style="min-height:100vh;">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-4">

            <div class="text-center mb-4">
                <h4 class="system-title">LapakBacaMu</h4>
                <small class="text-muted">Pendaftaran Akun</small>
            </div>

            <div class="card shadow-sm register-card border-0">
                <div class="card-body p-4">

                    <h5 class="text-center mb-4" style="color: var(--text-dark); font-weight:600;">
                        Register
                    </h5>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Nama Lengkap</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required autofocus>

                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Email</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required>

                            @error('email')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Password</label>

                            <div class="input-group">
                                <input type="password"
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       required>

                                <button type="button"
                                        class="btn btn-outline-secondary toggle-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            {{-- Password Rules --}}
                            <ul class="password-rules">
                                <li id="rule-length" class="rule-invalid">
                                    <i class="bi bi-x-circle rule-icon"></i>
                                    Minimal 8 karakter
                                </li>
                                <li id="rule-uppercase" class="rule-invalid">
                                    <i class="bi bi-x-circle rule-icon"></i>
                                    Minimal 1 huruf besar
                                </li>
                                <li id="rule-number" class="rule-invalid">
                                    <i class="bi bi-x-circle rule-icon"></i>
                                    Minimal 1 angka
                                </li>
                                <li id="rule-symbol" class="rule-invalid">
                                    <i class="bi bi-x-circle rule-icon"></i>
                                    Minimal 1 simbol
                                </li>
                            </ul>

                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label class="form-label small text-muted">Konfirmasi Password</label>

                            <div class="input-group">
                                <input type="password"
                                       class="form-control"
                                       name="password_confirmation"
                                       required>

                                <button type="button"
                                        class="btn btn-outline-secondary toggle-password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">
                                Register
                            </button>
                        </div>

                        <div class="text-center mt-4 small">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}" class="link-blue">
                                Login
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
