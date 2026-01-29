<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {

    /* Dashboard */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    /* Profile */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');



    Route::post(
        '/bookings/{booking}/check-in',
        [BookingController::class, 'checkIn']
    )->name('bookings.checkin');

    Route::post(
        '/bookings/{booking}/check-out',
        [BookingController::class, 'checkOut']
    )->name('bookings.checkout');
    Route::post(
        '/bookings/{booking}/checkout/pay',
        [BookingController::class, 'checkoutPay']
    )->name('bookings.checkout.pay');


    Route::resource('bookings', BookingController::class);


    Route::get(
        '/rooms/available',
        [RoomController::class, 'available']
    )->name('rooms.available');

    Route::resource('rooms', RoomController::class);
});

require __DIR__ . '/auth.php';
