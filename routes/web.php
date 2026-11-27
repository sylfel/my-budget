<?php

use App\Http\Controllers\BudgetController;
use App\Http\Controllers\BudgetUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/budget/{budget}', [BudgetController::class, 'show'])->name('budget');
    Route::get('/budget/{budget}/edit', [BudgetController::class, 'edit'])->name('budget.edit');
    Route::patch('/budget/{budget}/edit', [BudgetController::class, 'update'])->name('budget.update');

    Route::patch('/budget/{budget}/users', [BudgetUserController::class, 'store'])->name('budget-user.store');
    Route::patch('/budget/{budget}/users/{user}', [BudgetUserController::class, 'update'])->name('budget-user.update');
    Route::delete('/budget/{budget}/users/{user}', [BudgetUserController::class, 'destroy'])->name('budget-user.remove');
});

Route::get('/budget/{budget}/categories', [CategoryController::class, 'show']);
Route::get('/budget/{budget}/postes', [PosteController::class, 'show']);
Route::get('/budget/{budget}/users', [UserController::class, 'show']);
Route::get('/budget/{budget}/notes', [NoteController::class, 'show']);
Route::post('/budget/{budget}/notes', [NoteController::class, 'store']);
Route::delete('/budget/{budget}/notes/{note}', [NoteController::class, 'remove']);
Route::patch('/budget/{budget}/notes/{note}', [NoteController::class, 'update']);

require __DIR__.'/settings.php';
