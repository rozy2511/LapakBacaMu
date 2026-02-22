@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="fw-semibold mb-4">Dashboard User</h4>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Buku Aktif</h6>
                    <h3 class="fw-bold">{{ $activeLoans }}</h3>
                </div>
            </div>
            
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Terlambat</h6>
                    <h3 class="fw-bold text-danger">{{ $lateLoans }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Riwayat</h6>
                    <h3 class="fw-bold">{{ $totalLoans }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h6 class="fw-semibold mb-3">Riwayat Terbaru</h6>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLoans as $loan)
                        <tr>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->borrow_date->format('d M Y') }}</td>
                            <td>{{ $loan->due_date->format('d M Y') }}</td>
                            <td>
                                @if($loan->is_late)
                                    <span class="badge bg-danger">Terlambat</span>
                                @elseif(is_null($loan->return_date))
                                    <span class="badge bg-warning text-dark">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted text-center">
                                Belum ada riwayat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection
