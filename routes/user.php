<?php

use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\User\Auth\ForgotPasswordController;
use App\Http\Controllers\User\Auth\LoginController;
use App\Http\Controllers\User\Auth\RegisterController;
use App\Http\Controllers\User\Auth\ResetPasswordController;
use App\Http\Controllers\User\AuthorizationController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::name('user.')->group(function () {
    Route::post('check-mail', [RegisterController::class, 'checkUser'])->name('checkUser');

    Route::group(['middleware' => ['guest', 'admin.guest', 'receptionist.guest']], function () {
        Route::controller(LoginController::class)->group(function () {
            Route::get('/login', 'showLoginForm')->name('login');
            Route::post('/login', 'login');
        });

        Route::controller(RegisterController::class)->group(function () {
            Route::get('register', 'showRegistrationForm')->name('register');
            Route::post('register', 'register')->middleware('regStatus');
        });

        Route::controller(ForgotPasswordController::class)->group(function () {
            Route::get('password/reset', 'showLinkRequestForm')->name('password.request');
            Route::post('password/email', 'sendResetCodeEmail')->middleware('throttle:5,1')->name('password.email');
            Route::get('password/code-verify', 'codeVerify')->name('password.code.verify');
            Route::post('password/verify-code', 'verifyCode')->middleware('throttle:5,1')->name('password.verify.code');
        });

        Route::controller(ResetPasswordController::class)->group(function () {
            Route::post('password/reset', 'reset')->middleware('throttle:5,1')->name('password.update');
            Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
        });
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', function () {
            return redirect()->route('user.home');
        });

        Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])->name('logout');

        // Authorization cross-check routes
        Route::controller(AuthorizationController::class)->group(function () {
            Route::get('authorization', 'authorizeForm')->name('authorization');
            Route::get('resend-verify/{type}', 'sendVerifyCode')->middleware('throttle:5,1')->name('send.verify.code');
            Route::post('verify-email', 'emailVerification')->middleware('throttle:5,1')->name('verify.email');
            Route::post('verify-mobile', 'mobileVerification')->middleware('throttle:5,1')->name('verify.mobile');
        });

        Route::middleware('checkStatus')->group(function () {

            Route::get('user-data', [UserController::class, 'userData'])->name('data');
            Route::post('user-data', [UserController::class, 'userDataSubmit'])->name('data.submit');

            Route::middleware('regComplete')->group(function () {
                Route::get('dashboard', [UserController::class, 'home'])->name('home');
                Route::any('payment/history', [UserController::class, 'depositHistory'])->name('deposit.history');
                Route::get('attachment-download/{fileHash}', [UserController::class, 'attachmentDownload'])->name('attachment.download');

                /**
                 * Booking Information Routes
                 */
                Route::post('room/book-request', [BookingController::class, 'processBookingRequest'])->name('room.booking.request');
                Route::controller(BookingController::class)->group(function () {
                    Route::get('booking-requests', 'bookingRequestList')->name('booking.request.all');
                    Route::post('booking-request/delete/{id}', 'deleteBookingRequest')->name('booking.request.delete');
                    Route::get('bookings/my-bookings', 'allBookings')->name('booking.all');
                    Route::get('booking/payment/{id}', 'payment')->name('booking.payment');
                    Route::get('booking/details/{id}', 'bookingDetails')->name('booking.details');
                });

                /**
                 * Profile Settings Route
                 */
                Route::controller(ProfileController::class)->group(function () {
                    Route::get('profile', 'profile')->name('profile.setting');
                    Route::post('profile', 'submitProfile');
                    Route::get('change-password', 'changePassword')->name('change.password');
                    Route::post('change-password', 'submitPassword');
                });

                /**
                 * Payment Related Routes
                 */
                Route::controller(PaymentController::class)->group(function () {
                    Route::any('/payment', 'deposit')->name('deposit');
                    Route::post('payment/insert', 'depositInsert')->name('deposit.insert');
                    Route::get('payment/confirm', 'depositConfirm')->name('deposit.confirm');
                    Route::get('payment/manual', 'manualDepositConfirm')->name('deposit.manual.confirm');
                    Route::post('payment/manual', 'manualDepositUpdate')->name('deposit.manual.update');
                });
            });
        });
    });
});
