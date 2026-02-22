<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $activeLoans = $user->loans()
            ->whereNull('return_date')
            ->count();

        $lateLoans = $user->loans()
            ->whereNull('return_date')
            ->where('due_date', '<', now())
            ->count();

        $totalLoans = $user->loans()->count();

        $recentLoans = $user->loans()
            ->with('book')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'activeLoans',
            'lateLoans',
            'totalLoans',
            'recentLoans'
        ));
    }
}
