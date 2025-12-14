<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodItemController;
use App\Http\Middleware\AdminMiddleWare;
use App\Http\Middleware\MemberMiddleWare;

Route::resource('food_items', FoodItemController::class);
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/menu', [App\Http\Controllers\FoodItemController::class, 'index'])->name('food_items.index');
Route::get('/outlets', [App\Http\Controllers\OutletController::class, 'index'])->name('outlets.index');
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show')->middleware('auth');

Auth::routes();  // route untuk login register disini

Route::middleware(['role'])->group(function () {
    Route::get('/bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
    // Route::get('/bookings/create', [App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
});

// Route::middleware(['admin'])->group(function () {
//     Route::get('/bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings.index');
//     // Route::get('/bookings/create', [App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
//     Route::post('/bookings', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
// });

Route::middleware(['admin'])->group(function () {
    Route::get('/outlets/add', [App\Http\Controllers\OutletController::class, 'create'])->name('outlets.create');
    Route::post('/outlets/add', [App\Http\Controllers\OutletController::class, 'store'])->name('outlets.store');
    Route::get('/outlets/{outlet}/edit', [App\Http\Controllers\OutletController::class, 'edit'])->name('outlets.edit');
    Route::put('/outlets/{outlet}', [App\Http\Controllers\OutletController::class, 'update'])->name('outlets.update');
});

Route::middleware(['admin'])->group(function () {
    Route::get('/menu/add', [App\Http\Controllers\FoodItemController::class, 'create'])->name('menu.create');
    Route::post('/menu/add', [App\Http\Controllers\FoodItemController::class, 'store'])->name('menu.store');
    Route::get('/menu/{foodItem}/edit', [App\Http\Controllers\FoodItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{foodItem}', [App\Http\Controllers\FoodItemController::class, 'update'])->name('menu.update');
});

