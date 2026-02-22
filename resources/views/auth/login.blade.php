@extends('layouts.app')

@section('content')

<style>
    :root {
        --primary-blue: #1b3a57;
        --primary-blue-hover: #162c42;
        --bg-light: #f2f4f7;
        --text-dark: #1f2d3d;
    }

    body {
        background-color: var(--bg-light);
    }

    .system-title {
        color: var(--primary-blue);
        font-weight: 600;
        letter-spacing: 0.4px;
    }

    .login-card {
        border-radius: 8px;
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
</style>

<div class="container-fluid" style="min-height:100vh;">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">

        <div class="col-md-4">

            <!-- Title -->
            <div class="text-center mb-4">
                <h4 class="system-title">
                    LapakBacaMu
                </h4>
                <small class="text-muted">
                    Sistem Peminjaman Buku
                </small>
            </div>

            <!-- Card -->
            <div class="card shadow-sm login-card border-0">
                <div class="card-body p-4">

                    <h5 class="text-center mb-4" style="color: var(--text-dark); font-weight:600;">
                        Login
                    </h5>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label small text-muted">Email</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label small text-muted">Password</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Forgot -->
                        <div class="text-end mb-4">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="link-blue small">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-custom">
                                Login
                            </button>
                        </div>

                        <!-- Register -->
                        <div class="text-center mt-4 small">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}" class="link-blue">
                                Daftar
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
