<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - LapakBacaMu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f2f4f7;
        }

        .navbar-custom {
            background-color: #1b3a57;
        }

        .navbar-custom a {
            color: #e2e8f0;
            text-decoration: none;
            margin-right: 20px;
        }

        .navbar-custom a.active,
        .navbar-custom a:hover {
            color: #ffffff;
            font-weight: 500;
        }

        .content {
            padding: 25px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-custom px-4 py-3 d-flex justify-content-between">

    <div class="d-flex align-items-center">
        <span class="fw-semibold text-white me-4">
            LapakBacaMu
        </span>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.books.index') }}"
           class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
            Kelola Buku
        </a>

        <a href="{{ route('admin.loans.index') }}"
           class="{{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
            Peminjaman
        </a>
    </div>

    <div class="d-flex align-items-center text-white">

        <span class="me-3">
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-light">
                Logout
            </button>
        </form>

    </div>

</nav>

<div class="container-fluid content">
    @yield('content')
</div>

</body>
</html>