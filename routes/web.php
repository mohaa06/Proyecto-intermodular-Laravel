<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserReservationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ExportController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->hasRole('admin')
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:user|admin'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::get('/reservations', [UserReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [UserReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [UserReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}/edit', [UserReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/reservations/{reservation}', [UserReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/reservations/{reservation}', [UserReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('/reservations/{reservation}/pdf', [UserReservationController::class, 'downloadPdf'])->name('reservations.pdf');

    Route::get('/availability', [UserDashboardController::class, 'availability'])->name('availability');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', AdminUserController::class);
    Route::resource('resources', AdminResourceController::class);
    Route::resource('reservations', AdminReservationController::class);

    Route::patch('/reservations/{reservation}/approve', [AdminReservationController::class, 'approve'])->name('reservations.approve');
    Route::patch('/reservations/{reservation}/reject', [AdminReservationController::class, 'reject'])->name('reservations.reject');
    Route::patch('/reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');

    Route::get('/exports/reservations/csv', [ExportController::class, 'reservationsCsv'])->name('exports.reservations.csv');
    Route::get('/exports/reservations/pdf', [ExportController::class, 'reservationsPdf'])->name('exports.reservations.pdf');
});

require __DIR__.'/auth.php';