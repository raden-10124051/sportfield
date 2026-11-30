<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FieldController as AdminFieldController;
use App\Http\Controllers\Admin\OperationalScheduleController as AdminOperationalScheduleController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Public / Landing & Field Browsing
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');
Route::get('/fields/{field}', [FieldController::class, 'show'])->name('fields.show');

// Authentication
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Player-only Reservation & Mock Payment Routes
Route::middleware(['auth', 'role:player'])->group(function (): void {
    Route::post('/fields/{field}/reserve', [ReservationController::class, 'store'])
        ->name('reservations.store');

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])
        ->name('reservations.show');

    Route::get('/reservations/{reservation}/payment', [PaymentController::class, 'show'])
        ->name('reservations.payment');
    Route::post('/reservations/{reservation}/payment', [PaymentController::class, 'process'])
        ->name('reservations.payment.process');
    Route::post('/reservations/{reservation}/simulate-expire', [PaymentController::class, 'simulateExpire'])
        ->name('reservations.payment.simulate-expire');
});

// Admin-only Dashboard & Management Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('fields', AdminFieldController::class)->except(['show']);
        Route::resource('schedules', AdminOperationalScheduleController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');
        Route::patch('/reservations/{reservation}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
    });
