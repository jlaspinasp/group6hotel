<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontDeskController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\GuestPortalController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $roomTypes = \App\Models\RoomType::with(['rooms' => fn ($q) => $q->whereNotNull('image')->limit(1)])
        ->withCount('rooms')
        ->orderBy('base_price')
        ->get();

    return view('welcome', compact('roomTypes'));
})->name('home');

// Public booking (no account needed)
Route::get('book', [BookingController::class, 'search'])->name('booking.search');
Route::get('book/details', [BookingController::class, 'details'])->name('booking.details');
Route::post('book', [BookingController::class, 'store'])->middleware('throttle:6,1')->name('booking.store');
Route::get('find-booking', [BookingController::class, 'lookupForm'])->name('booking.lookup');
Route::post('find-booking', [BookingController::class, 'lookup'])->middleware('throttle:10,1')->name('booking.lookup.submit');
Route::get('booking/{reservation}', [BookingController::class, 'show'])->name('booking.show');
Route::patch('booking/{reservation}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::get('booking/{reservation}/bill', [BookingController::class, 'bill'])->name('booking.bill');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Any logged-in user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

// Admin and staff
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::resource('rooms', RoomController::class)->except('show');
    Route::resource('guests', GuestController::class)->except('show');
    Route::resource('reservations', ReservationController::class)->except('show');
    Route::patch('reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservations.cancel');

    Route::get('front-desk', [FrontDeskController::class, 'index'])->name('front-desk.index');
    Route::post('front-desk/{reservation}/check-in', [FrontDeskController::class, 'checkIn'])->name('front-desk.check-in');
    Route::post('front-desk/{reservation}/check-out', [FrontDeskController::class, 'checkOut'])->name('front-desk.check-out');
    Route::patch('front-desk/rooms/{room}/clean', [FrontDeskController::class, 'markClean'])->name('front-desk.clean');

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::post('invoices/{invoice}/items', [InvoiceController::class, 'addItem'])->name('invoices.items.store');
    Route::delete('invoices/{invoice}/items/{item}', [InvoiceController::class, 'removeItem'])->name('invoices.items.destroy');
    Route::patch('invoices/{invoice}/discount', [InvoiceController::class, 'updateDiscount'])->name('invoices.discount');
    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'addPayment'])->name('invoices.payments.store');
});

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('room-types', RoomTypeController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/reservations', [ReportController::class, 'reservations'])->name('reports.reservations');
    Route::get('reports/occupancy', [ReportController::class, 'occupancy'])->name('reports.occupancy');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// Registered guests only
Route::middleware(['auth', 'role:guest'])->prefix('portal')->name('portal.')->group(function () {
    Route::redirect('rooms', '/book')->name('rooms');   // booking now lives at /book
    Route::get('reservations', [GuestPortalController::class, 'reservations'])->name('reservations');
    Route::patch('reservations/{reservation}/cancel', [GuestPortalController::class, 'cancel'])->name('cancel');
    Route::get('bills/{invoice}', [GuestPortalController::class, 'bill'])->name('bill');
});

require __DIR__.'/auth.php';