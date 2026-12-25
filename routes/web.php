<?php

use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\Hotel\RoomController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);

Route::controller(SiteController::class)->group(function () {
    Route::get('placeholder-image/{size?}', 'placeholderImage')->name('placeholder.image');
    Route::get('language', 'changeLanguage')->name('lang');

    Route::post('subscribe', 'subscribe')->name('subscribe');

    Route::post('contact/send-email', 'contactSubmit')->name('contact.email');
});

/**
 * Hotel Room Routes
 */
Route::any('rooms', [RoomController::class, 'index'])->name('room.index');
Route::get('rooms/{roomType}', [RoomController::class, 'roomDetail'])->name('room.detail');
Route::get('rooms/{roomType}/{any?}', [RoomController::class, 'roomDetail']);

/**
 * Blog Page Routes
 */
Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('blog/{name}', [BlogController::class, 'detail'])->name('blog.detail');

// User Support Ticket
Route::controller(TicketController::class)->prefix('ticket')->group(function () {
    Route::get('/', 'supportTicket')->name('ticket');
    Route::get('/new', 'openSupportTicket')->name('ticket.open');
    Route::post('/create', 'storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'replyTicket')->name('ticket.reply');
    Route::post('/close/{ticket}', 'closeTicket')->name('ticket.close');
    Route::get('/download/{ticket}', 'ticketDownload')->name('ticket.download');
});

/**
 * Miscelloneous routes
 */
Route::get('cookie/accept', [SiteController::class, 'cookieAccept'])->name('cookie.accept');
Route::get('cookie/policy', [SiteController::class, 'cookiePolicy'])->name('cookie.policy');
Route::post('cookie/policy', [SiteController::class, 'cookiePolicy']);

Route::get('maintenance', [SiteController::class, 'maintenance'])->name('maintenance')->withoutMiddleware('maintenance');

/**
 * Catch all other routes
 */
Route::get('/{any?}', [HomeController::class, 'page'])->where('any', '.*');

/*
Route::get('app/deposit/confirm/{hash}', 'Gateway\PaymentController@appDepositConfirm')->name('deposit.app.confirm');


Route::controller('SiteController')->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');
    Route::get('room-type-filter', 'filterRoomType')->name('room.type.filter');

    Route::get('updates', 'blog')->name('blog');
    Route::get('full-article/{slug}/{id}', 'blogDetails')->name('blog.details');
    Route::get('book-online', 'roomTypes')->name('room.types');
    Route::get('room-type/{id}/{slug}', 'roomTypeDetails')->name('room.type.details');
    Route::get('room-search', 'checkRoomAvailability')->name('room.available.search');

    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');

    Route::post('send-booking-request', 'sendBookingRequest')->name('booking.request');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
    Route::post('subscribe', 'subscribe')->name('subscribe');
});

*/
