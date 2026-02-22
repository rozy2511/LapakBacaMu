<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('books', BookController::class);

        Route::get('/loans', [LoanController::class, 'index'])
            ->name('loans.index');

        Route::post('/loans/{loan}/return', [LoanController::class, 'return'])
            ->name('loans.return');
});

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/books', [UserBookController::class, 'index'])
            ->name('books.index');

        Route::post('/books/{book}/borrow', [UserBookController::class, 'borrow'])
            ->name('books.borrow');
});