@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="mb-4 fw-semibold">Daftar Buku</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('error'))
        <div class="alert alert-danger">
            {{ $errors->first('error') }}
        </div>
    @endif

    <div class="row">
        @foreach($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-semibold">{{ $book->title }}</h6>
                        <p class="text-muted small mb-2">
                            {{ $book->author }}
                        </p>

                        <p class="small">
                            Tersedia: {{ $book->available_stock }}
                        </p>

                        <form action="{{ route('user.books.borrow', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm w-100">
                                Pinjam
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{ $books->links() }}

</div>

@endsection
