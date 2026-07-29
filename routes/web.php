<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Category CRUD
Route::resource('categories', CategoryController::class);

Route::get(
    '/reports',
    [ReportController::class, 'index']
)->name('reports.index');

Route::get(
    '/reports/export/pdf',
    [ReportController::class, 'exportPdf']
)->name('reports.export.pdf');

Route::get(
    '/reports/export/excel',
    [ReportController::class, 'exportExcel']
)->name('reports.export.excel');

    Route::get(
    'categories-trash',
    [CategoryController::class, 'trash']
)->name('categories.trash');

Route::patch(
    'categories/{id}/restore',
    [CategoryController::class, 'restore']
)->name('categories.restore');

Route::delete(
    'categories/{id}/force-delete',
    [CategoryController::class, 'forceDelete']
)->name('categories.force-delete');

Route::view('/test-icon', 'test');

Route::resource('transactions', TransactionController::class);

});

/*
|--------------------------------------------------------------------------
| Breeze Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';