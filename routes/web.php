<?php

use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/category', CategoryController::class);
    Route::resource('/expense', ExpenseController::class);

    Route::get('/view/expense', [AdminExpenseController::class, 'index'])->name('admin.expense.view');
    Route::post('/approve/expense/{expense}', [AdminExpenseController::class, 'approve'])->name('admin.expense.approve');
    Route::post('/reject/expense/{expense}', [AdminExpenseController::class, 'reject'])->name('admin.expense.reject');
});

require __DIR__ . '/auth.php';
