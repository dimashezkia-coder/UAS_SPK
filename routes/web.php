<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\AhpController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\TopsisController;

// Auth Routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Supplier CRUD
    Route::resource('suppliers', SupplierController::class);

    // Criteria CRUD
    Route::resource('criteria', CriterionController::class);

    // AHP Weight Calculations
    Route::get('/ahp', [AhpController::class, 'index'])->name('ahp.index');
    Route::post('/ahp', [AhpController::class, 'update'])->name('ahp.update');

    // Evaluations
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');

    // TOPSIS Steps and Rankings
    Route::get('/topsis', [TopsisController::class, 'index'])->name('topsis.index');
    Route::get('/reports', [TopsisController::class, 'report'])->name('reports.index');
});
