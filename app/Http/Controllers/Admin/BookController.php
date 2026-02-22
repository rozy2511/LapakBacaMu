<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display list of books
     */
    public function index()
    {
        $books = Book::latest()->paginate(10);

        return view('admin.books.index', compact('books'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.books.create');
    }

    /**
     * Store new book
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
        ]);

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'stock' => $request->stock,
            'available_stock' => $request->stock,
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Show edit form
     */
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    /**
     * Update book
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
        ]);

        // Hitung jumlah buku yang sedang dipinjam (aktif)
        $activeLoans = $book->loans()
            ->whereNull('return_date')
            ->count();

        // Validasi: stock tidak boleh kurang dari buku yang sedang dipinjam
        if ($request->stock < $activeLoans) {
            return back()
                ->withErrors([
                    'stock' => 'Stock tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam (' . $activeLoans . ').'
                ])
                ->withInput();
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'stock' => $request->stock,
            'available_stock' => $request->stock - $activeLoans,
        ]);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Delete book
     */
    public function destroy(Book $book)
    {
        $activeLoans = $book->loans()
            ->whereNull('return_date')
            ->exists();

        if ($activeLoans) {
            return back()->withErrors([
                'error' => 'Buku tidak dapat dihapus karena masih sedang dipinjam.'
            ]);
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
