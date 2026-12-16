<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FareCalculatorController;
use App\Http\Controllers\FareLedgerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\TrustScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Guest Auth Routes (Common Workflow 1)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{token}', [AuthController::class, 'verifyEmail'])->name('verification.verify');
});

// Verified Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-specific dashboards (Common Workflow 1 & 2)
    Route::get('/rider/dashboard', [DashboardController::class, 'riderDashboard'])
        ->middleware('role:rider')
        ->name('rider.dashboard');

    Route::get('/driver/dashboard', [DashboardController::class, 'driverDashboard'])
        ->middleware('role:driver')
        ->name('driver.dashboard');

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::post('/drivers/{user}/approve', [AdminController::class, 'approveDriver'])->name('drivers.approve');
        Route::post('/drivers/{user}/reject', [AdminController::class, 'rejectDriver'])->name('drivers.reject');
        Route::post('/areas', [AdminController::class, 'storeArea'])->name('areas.store');
        Route::put('/areas/{area}', [AdminController::class, 'updateArea'])->name('areas.update');
        Route::delete('/areas/{area}', [AdminController::class, 'destroyArea'])->name('areas.destroy');
        Route::post('/pickup-points', [AdminController::class, 'storePickupPoint'])->name('pickup-points.store');
        Route::put('/pickup-points/{pickupPoint}', [AdminController::class, 'updatePickupPoint'])->name('pickup-points.update');
        Route::delete('/pickup-points/{pickupPoint}', [AdminController::class, 'destroyPickupPoint'])->name('pickup-points.destroy');
        Route::post('/route-distances', [AdminController::class, 'storeRouteDistance'])->name('route-distances.store');
        Route::post('/trust/{user}/recalculate', [TrustScoreController::class, 'recalculateForUser'])->name('trust.recalculate');
    });

    // Module 1 Feature 2: User Profile & Vehicle Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/payment-method', [ProfileController::class, 'updatePaymentMethod'])->name('profile.payment-method.update');
    Route::put('/profile/vehicle', [ProfileController::class, 'updateVehicle'])
        ->middleware('role:driver')
        ->name('profile.vehicle.update');

    // Module 1 Feature 2: Unified Current & Past Bookings (with contact privacy)
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('/fare-ledger', [FareLedgerController::class, 'index'])->name('fare-ledger.index');
    Route::patch('/fare-ledger/{fareLedger}/settle', [FareLedgerController::class, 'settle'])->name('fare-ledger.settle');

    // Module 3 Feature 3: Trust Score, Verified Badge & Loyal Client Cashback / Discount
    Route::get('/trust-score', [TrustScoreController::class, 'index'])->name('trust.index');
    Route::post('/trust-score/refresh', [TrustScoreController::class, 'refresh'])->name('trust.refresh');
    Route::put('/trust-score/loyalty-preference', [TrustScoreController::class, 'updateLoyaltyPreference'])->name('trust.loyalty-preference');

    // Module 2 Feature 2: Non-Profit Distance-Based Fare Estimator & Cost-Split Calculator
    Route::get('/fare-calculator', [FareCalculatorController::class, 'index'])->name('calculator.index');
    Route::post('/fare-calculator/estimate', [FareCalculatorController::class, 'estimate'])->name('calculator.estimate');

    // Rides (Browse / Book / Post for Approved Drivers)
    Route::get('/rides', [RideController::class, 'index'])->name('rides.index');
    Route::post('/rides/{ride}/book', [RideController::class, 'book'])->name('rides.book');

    Route::middleware(['role:driver', 'driver.approved'])->group(function () {
        Route::get('/rides/create', [RideController::class, 'create'])->name('rides.create');
        Route::post('/rides', [RideController::class, 'store'])->name('rides.store');
        Route::patch('/rides/{ride}', [RideController::class, 'update'])->name('rides.update');
        Route::post('/rides/{ride}/cancel', [RideController::class, 'cancel'])->name('rides.cancel');
        Route::post('/rides/{ride}/complete', [RideController::class, 'complete'])->name('rides.complete');
    });
});
