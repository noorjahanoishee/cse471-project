<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BuddyController;
use App\Http\Controllers\CarpoolSquadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FareCalculatorController;
use App\Http\Controllers\FavoriteRouteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\RideMatchingController;
use App\Http\Controllers\RideSearchController;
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
    Route::post('/notifications/read', [BookingController::class, 'markNotificationsRead'])->name('notifications.read');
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
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
        Route::post('/drivers/{user}/approve', [AdminController::class, 'approveDriver'])->name('drivers.approve');
        Route::post('/drivers/{user}/reject', [AdminController::class, 'rejectDriver'])->name('drivers.reject');
        Route::post('/pickup-points', [AdminController::class, 'storePickupPoint'])->name('pickup-points.store');
        Route::post('/route-distances', [AdminController::class, 'storeRouteDistance'])->name('route-distances.store');
        Route::post('/ratings/{rating}/approve', [RatingController::class, 'approve'])->name('ratings.approve');
        Route::post('/ratings/{rating}/reject', [RatingController::class, 'reject'])->name('ratings.reject');
    });

    // Module 1 Feature 2: User Profile & Vehicle Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/vehicle', [ProfileController::class, 'updateVehicle'])
        ->middleware('role:driver')
        ->name('profile.vehicle.update');

    // Module 1 Feature 2: Unified Current & Past Bookings (with contact privacy)
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');

    // Rating & Feedback System (Completed Bookings Only + Fraud Detection)
    Route::post('/bookings/{booking}/ratings', [RatingController::class, 'store'])->name('bookings.ratings.store');
    Route::get('/users/{user}/ratings', [RatingController::class, 'showProfile'])->name('users.ratings');

    // Module 2 Feature 2: Non-Profit Distance-Based Fare Estimator & Cost-Split Calculator
    Route::get('/fare-calculator', [FareCalculatorController::class, 'index'])->name('calculator.index');
    Route::post('/fare-calculator/estimate', [FareCalculatorController::class, 'estimate'])->name('calculator.estimate');

    // Rides (Browse / Book / Post for Approved Drivers)
    Route::get('/rides', [RideController::class, 'index'])->name('rides.index');
    Route::post('/rides/{ride}/book', [RideController::class, 'book'])
        ->middleware('role:rider')
        ->name('rides.book');

    Route::middleware(['role:driver', 'driver.approved'])->group(function () {
        Route::get('/rides/create', [RideController::class, 'create'])->name('rides.create');
        Route::post('/rides', [RideController::class, 'store'])->name('rides.store');
    });

    // M1-1: Favorite Routes & Quick Booking
    Route::get('/favorite-routes', [FavoriteRouteController::class, 'webIndex'])->name('favorite-routes.index');
    Route::post('/favorite-routes', [FavoriteRouteController::class, 'webStore'])->name('favorite-routes.store');
    Route::get('/favorite-routes/{id}/edit', [FavoriteRouteController::class, 'webEdit'])->whereNumber('id')->name('favorite-routes.edit');
    Route::put('/favorite-routes/{id}', [FavoriteRouteController::class, 'webUpdate'])->whereNumber('id')->name('favorite-routes.update');
    Route::delete('/favorite-routes/{id}', [FavoriteRouteController::class, 'webDestroy'])->whereNumber('id')->name('favorite-routes.destroy');
    Route::get('/favorite-routes/{id}/quick-search', [FavoriteRouteController::class, 'webQuickSearch'])->whereNumber('id')->name('favorite-routes.quick-search');
    Route::post('/quick-bookings', [FavoriteRouteController::class, 'webQuickBook'])->name('quick-bookings.store');

    // M1-4: Carpool Squad & Buddy Management
    Route::get('/buddies', [BuddyController::class, 'index'])->name('buddies.index');
    Route::post('/buddies', [BuddyController::class, 'store'])->name('buddies.store');
    Route::delete('/buddies/{id}', [BuddyController::class, 'destroy'])->whereNumber('id')->name('buddies.destroy');

    Route::post('/squads', [CarpoolSquadController::class, 'webStore'])->name('squads.store');
    Route::delete('/squads/{id}', [CarpoolSquadController::class, 'webDestroy'])->whereNumber('id')->name('squads.destroy');
    Route::post('/squads/{id}/invite', [CarpoolSquadController::class, 'webInvite'])->whereNumber('id')->name('squads.invite');
    Route::patch('/squads/{squadId}/members/{memberId}/accept', [CarpoolSquadController::class, 'webAcceptInvite'])->whereNumber(['squadId', 'memberId'])->name('squads.members.accept');
    Route::delete('/squads/{squadId}/members/{memberId}', [CarpoolSquadController::class, 'webRemoveMember'])->whereNumber(['squadId', 'memberId'])->name('squads.members.remove');
    Route::post('/squads/{id}/schedules', [CarpoolSquadController::class, 'webShareSchedule'])->whereNumber('id')->name('squads.schedules.store');
    Route::delete('/squads/{squadId}/schedules/{scheduleId}', [CarpoolSquadController::class, 'webDeleteSchedule'])->whereNumber(['squadId', 'scheduleId'])->name('squads.schedules.destroy');

    // M1-5: Ride Search & Filter
    Route::get('/ride-search', [RideSearchController::class, 'webIndex'])->name('ride-search.index');

    // M2-1: Smart Ride Matching & Ranking
    Route::get('/ride-matching', [RideMatchingController::class, 'webIndex'])->name('ride-matching.index');
    Route::post('/ride-matching', [RideMatchingController::class, 'webMatch'])->name('ride-matching.match');
});
