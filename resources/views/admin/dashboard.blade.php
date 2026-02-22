@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <h4 class="fw-semibold mb-4">Dashboard Admin</h4>

    {{-- Statistik --}}
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card border">
                <div class="card-body">
                    <small class="text-muted">Total Buku</small>
                    <h4 class="mb-0">{{ $totalBooks }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border">
                <div class="card-body">
                    <small class="text-muted">Total User</small>
                    <h4 class="mb-0">{{ $totalUsers }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border">
                <div class="card-body">
                    <small class="text-muted">Sedang Dipinjam</small>
                    <h4 class="mb-0">{{ $borrowedBooks }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border">
                <div class="card-body">
                    <small class="text-muted">Terlambat</small>
                    <h4 class="mb-0 text-danger">{{ $lateBooks }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="card border">
        <div class="card-body">

            <h6 class="fw-semibold mb-3">Peminjaman Terbaru</h6>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($recentLoans as $loan)
                        <tr>
                            <td>{{ $loan->user->name }}</td>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->borrow_date->format('d M Y') }}</td>
                            <td>{{ $loan->due_date->format('d M Y') }}</td>
                            <td>
                                @if($loan->is_late)
                                    <span class="badge bg-danger">Terlambat</span>
                                @elseif(is_null($loan->return_date))
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada aktivitas.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection