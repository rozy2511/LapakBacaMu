<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])
            ->whereNull('return_date')
            ->latest()
            ->paginate(10);

        return view('admin.loans.index', compact('loans'));
    }

    public function return(Loan $loan)
    {
        if ($loan->return_date !== null) {
            return back()->withErrors([
                'error' => 'Buku sudah dikembalikan.'
            ]);
        }

        DB::transaction(function () use ($loan) {

            $loan->update([
                'return_date' => now(),
                'status' => 'returned',
            ]);

            $loan->book->increment('available_stock');
        });

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi.');
    }
}