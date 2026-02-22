@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-semibold mb-1">Tambah Buku</h4>
        <small class="text-muted">Tambahkan buku baru ke sistem.</small>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('admin.books.store') }}" method="POST">
                @csrf

                {{-- Judul --}}
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror">

                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Penulis --}}
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text"
                           name="author"
                           value="{{ old('author') }}"
                           class="form-control @error('author') is-invalid @enderror">

                    @error('author')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                              rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Stock --}}
                <div class="mb-4">
                    <label class="form-label">Stock</label>
                    <input type="number"
                           name="stock"
                           value="{{ old('stock') }}"
                           min="0"
                           class="form-control @error('stock') is-invalid @enderror">

                    @error('stock')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.books.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Buku
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
