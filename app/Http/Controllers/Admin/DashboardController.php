<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();

        $totalUsers = User::where('role', 'user')->count();

        $borrowedBooks = Loan::whereNull('return_date')->count();

        $lateBooks = Loan::whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();

        $recentLoans = Loan::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'borrowedBooks',
            'lateBooks',
            'recentLoans'
        ));
    }
}