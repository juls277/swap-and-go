<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemModerationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingPickupController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventApplicationController;
use App\Http\Controllers\NewsPostController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/items/create', [ItemController::class, 'create'])
    ->middleware('auth')
    ->name('items.create');

Route::post('/items', [ItemController::class,'store'])
    ->middleware('auth')
    ->name('items.store');

Route::get('/moderator/items', [ItemModerationController::class, 'index'])
    ->middleware('auth', 'can:moderator')
    ->name('moderation.index');

Route::get('/moderator/items/{item}/photo', [ItemModerationController::class, 'photo'])
    ->middleware(['auth', 'can:moderator'])
    ->name('moderation.photo');

Route::patch('/moderator/items/{item}/review', [ItemModerationController::class, 'review'])
    ->middleware(['auth', 'can:moderator'])
    ->name('moderation.review');

Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');
    
Route::get('/items/{item}/photo', [ItemController::class, 'photo'])
    ->name('items.photo');

Route::post('/items/{item}/bookings', [BookingController::class, 'store'])
    ->middleware('auth')
    ->name('bookings.store');

Route::get('/bookings', [BookingController::class, 'index'])
    ->middleware('auth')
    ->name('bookings.index');

Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
    ->middleware('auth')
    ->name('bookings.cancel');
Route::get('/moderator/bookings', [BookingPickupController::class, 'index'])
    ->middleware(['auth', 'can:moderator'])
    ->name('moderation.bookings.index');

Route::patch('/moderator/bookings/{booking}/pickup', [BookingPickupController::class, 'confirm'])
    ->middleware(['auth', 'can:moderator'])
    ->name('moderation.bookings.confirm');

Route::middleware('auth')->group(function () {
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/apply', [EventApplicationController::class, 'create'])->name('event-applications.create');
    Route::post('/events/{event}/applications', [EventApplicationController::class, 'store'])->name('event-applications.store');
    Route::get('/news/{newsPost}', [NewsPostController::class, 'show'])->name('news.show');
});
