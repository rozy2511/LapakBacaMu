@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-semibold">Kelola Buku</h4>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
            + Tambah Buku
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Stock</th>
                            <th>Tersedia</th>
                            <th>Dipinjam</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($books as $index => $book)
                            @php
                                $borrowed = $book->stock - $book->available_stock;
                            @endphp
                            <tr>
                                <td>{{ $books->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    <span class="badge bg-dark">
                                        {{ $book->stock }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ $book->available_stock }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $borrowed }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.books.edit', $book) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.books.destroy', $book) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data buku.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $books->links() }}
    </div>

</div>

@endsection
