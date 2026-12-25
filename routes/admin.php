<?php

use App\Http\Controllers\Admin\AmenitiesController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\AutomaticGatewayController;
use App\Http\Controllers\Admin\BedTypeController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ComplementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\ExtensionController;
use App\Http\Controllers\Admin\ExtraServiceController;
use App\Http\Controllers\Admin\Frontend\AnnouncementPopupController;
use App\Http\Controllers\Admin\Frontend\BlogCategoryController;
use App\Http\Controllers\Admin\Frontend\BlogController;
use App\Http\Controllers\Admin\Frontend\BrandController;
use App\Http\Controllers\Admin\Frontend\CustomPageController;
use App\Http\Controllers\Admin\Frontend\FacilityController;
use App\Http\Controllers\Admin\Frontend\PackageController;
use App\Http\Controllers\Admin\Frontend\FaqController;
use App\Http\Controllers\Admin\Frontend\GalleryController;
use App\Http\Controllers\Admin\Frontend\GalleryImageController;
use App\Http\Controllers\Admin\Frontend\Home\SectionSetupController;
use App\Http\Controllers\Admin\Frontend\Home\ThemeSetupController;
use App\Http\Controllers\Admin\Frontend\MenuSettings;
use App\Http\Controllers\Admin\Frontend\SeoManagerController;
use App\Http\Controllers\Admin\Frontend\SliderController;
use App\Http\Controllers\Admin\Frontend\SocialLinkController;
use App\Http\Controllers\Admin\Frontend\TestimonialController;
use App\Http\Controllers\Admin\Frontend\ThemeController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\ManageBookingRequestController;
use App\Http\Controllers\Admin\ManageUsersController;
use App\Http\Controllers\Admin\ManualGatewayController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReceptionistController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\SystemController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin.guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/', [LoginController::class, 'login']);
    Route::post('demo-login', [LoginController::class, 'demoLogin'])->name('demo.login');

    // Admin Password Reset
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('password/reset', 'showLinkRequestForm')->name('password.reset');
        Route::post('password/reset', 'sendResetCodeEmail')->middleware('throttle:5,1');
        Route::get('password/code-verify', 'codeVerify')->name('password.code.verify');
        Route::post('password/verify-code', 'verifyCode')->middleware('throttle:5,1')->name('password.verify.code');
    });

    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'reset')->middleware('throttle:5,1')->name('password.change');
    });
});

Route::middleware('admin')->group(function () {

    /**
     * Admin Dashboard & Profile
     */
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile', [ProfileController::class, 'profileUpdate'])->name('profile.update');
    Route::get('password', [ProfileController::class, 'password'])->name('password');
    Route::post('password', [ProfileController::class, 'passwordUpdate'])->name('password.update');
    Route::match(['get', 'post'], 'logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('download-attachments/{file_hash}', [SettingController::class, 'downloadAttachment'])->name('download.attachment');

    /**
     * Receptionist Manage Routes
     */
    Route::name('receptionist.')->prefix('receptionist')->group(function () {
        Route::get('', [ReceptionistController::class, 'index'])->name('all');
        Route::post('{id?}', [ReceptionistController::class, 'save'])->name('save');
        Route::get('login/{id}', [ReceptionistController::class, 'login'])->name('login');
    });

    /**
     * User Manager Routes
     */
    Route::controller(ManageUsersController::class)->name('users.')->prefix('users')->group(function () {
        Route::get('users', 'allUsers')->name('all');
        Route::get('active', 'activeUsers')->name('active');
        Route::get('banned', 'bannedUsers')->name('banned');
        Route::get('email-verified', 'emailVerifiedUsers')->name('email.verified');
        Route::get('email-unverified', 'emailUnverifiedUsers')->name('email.unverified');
        Route::get('mobile-unverified', 'mobileUnverifiedUsers')->name('mobile.unverified');
        Route::get('mobile-verified', 'mobileVerifiedUsers')->name('mobile.verified');

        Route::get('detail/{id}', 'detail')->name('detail');
        Route::post('update/{id}', 'update')->name('update');
        Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
        Route::post('send-notification/{id}', 'sendNotificationSingle');
        Route::get('login/{id}', 'login')->name('login');
        Route::post('status/{id}', 'status')->name('status');

        Route::get('send-notification', 'showNotificationAllForm')->name('notification.all');
        Route::post('send-notification', 'sendNotificationAll')->name('notification.all.send');
        Route::get('notification-log/{id}', 'notificationLog')->name('notification.log');
    });

    /**
     *  Admin Notification Routes
     */
    Route::get('notifications', [ProfileController::class, 'notifications'])->name('notifications');
    Route::get('notification/read/{id}', [ProfileController::class, 'notificationRead'])->name('notification.read');
    Route::get('notifications/read-all', [ProfileController::class, 'readAll'])->name('notifications.readAll');

    /**
     * Hotel Room Manage Routes
     */
    Route::name('hotel.')->prefix('hotel')->group(function () {
        Route::get('amenities', [AmenitiesController::class, 'index'])->name('amenity.all');
        Route::post('amenities/save/{id?}', [AmenitiesController::class, 'save'])->name('amenity.save');

        // Bed Type Manage routes
        Route::controller(BedTypeController::class)->name('bed.')->prefix('bed-list')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('delete/{id}', 'delete')->name('delete');
        });

        // Complement Manage routes
        Route::controller(ComplementController::class)->name('complement.')->prefix('complements')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
        });

        // Room Type Manage routes
        Route::controller(RoomTypeController::class)->name('room.type.')->prefix('room-type')->group(function () {
            Route::get('', 'index')->name('all');
            Route::get('create', 'create')->name('create');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });

        // Room Manage routes
        Route::controller(RoomController::class)->name('room.')->prefix('room')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('update/status/{id}', 'status')->name('status');
        });

        // Extra Service for Room routes
        Route::resource('extra-services', ExtraServiceController::class)
            ->parameter('extra-services', 'service')
            ->except(['create', 'edit', 'show']);
    });

    /**
     * Manage Room Reservations & Booking Requests
     */
    Route::controller(BookingController::class)->group(function () {
        Route::get('book-room', 'room')->name('book.room');
        Route::post('room-book', 'book')->name('room.book');
        Route::get('room/search', 'searchRoom')->name('room.search');

        Route::name('booking.')->prefix('booking')->group(function () {
            Route::get('all-bookings', 'allBookingList')->name('all');
            Route::get('approved', 'activeBookings')->name('active');

            Route::post('booking/cancel/{bookingId}', 'cancelBooking')->name('cancel');
            Route::get('checked-out-booking', 'checkedOutBookingList')->name('checked_out.list');
            Route::get('cancelled-bookings', 'cancelledBookingList')->name('cancelled.list');
            Route::post('booking-merge/{id}', 'mergeBooking')->name('merge');

            Route::get('booking-checkout/{id}', 'checkOutPreview')->name('checkout');
            Route::post('booking-checkout/{id}', 'checkOut');

            Route::post('booking/payment/partial/{id}', 'payment')->name('payment.partial');

            Route::get('booking-invoice/{bookingId}', 'generateInvoice')->name('invoice');

            Route::get('booking/details/{bookingId}', 'bookingDetails')->name('details');
            Route::get('booking/extra-service/details/{bookingId}', 'extraServiceDetail')->name('service.details');
            Route::get('booking/todays/booked-room', 'todaysBooked')->name('todays.booked');
        });

        Route::post('booked-room/cancel/{id}', 'cancelBookedRoom')->name('booked.room.cancel');
        Route::post('cancel-booking/{id}/{day}', 'cancelBookingByDate')->name('booked.day.cancel');
    });

    Route::controller(ManageBookingRequestController::class)->group(function () {
        Route::get('booking-requests', 'index')->name('booking.request.all');
        Route::get('booking-request/cancelled', 'cancelledBookings')->name('booking.request.cancelled');
        Route::get('booking-request-approve/{id}', 'approve')->name('booking.request.approve');
        Route::post('booking-request-cancel/{id}', 'cancel')->name('booking.request.cancel');
        Route::post('assign-room', 'assignRoom')->name('assign.room');
    });

    // Subscriber
    Route::controller(SubscriberController::class)->group(function () {
        Route::get('subscriber', 'index')->name('subscriber.index');
        Route::get('subscriber/send-email', 'sendEmailForm')->name('subscriber.send.email');
        Route::post('subscriber/send-email', 'sendEmail');
        Route::post('subscriber/remove/{id}', 'remove')->name('subscriber.remove');
    });

    // Deposit Gateway
    Route::name('gateway.')->prefix('gateway')->group(function () {

        // Automatic Gateway
        Route::controller(AutomaticGatewayController::class)->group(function () {
            Route::get('automatic', 'index')->name('automatic.index');
            Route::get('automatic/edit/{alias}', 'edit')->name('automatic.edit');
            Route::post('automatic/update/{code}', 'update')->name('automatic.update');
            Route::post('automatic/remove/{id}', 'remove')->name('automatic.remove');
            Route::post('automatic/activate/{code}', 'activate')->name('automatic.activate');
            Route::post('automatic/deactivate/{code}', 'deactivate')->name('automatic.deactivate');
        });

        // Manual Methods
        Route::controller(ManualGatewayController::class)->group(function () {
            Route::get('manual', 'index')->name('manual.index');
            Route::get('manual/new', 'create')->name('manual.create');
            Route::post('manual/new', 'store')->name('manual.store');
            Route::get('manual/edit/{alias}', 'edit')->name('manual.edit');
            Route::post('manual/update/{id}', 'update')->name('manual.update');
            Route::post('manual/activate/{code}', 'activate')->name('manual.activate');
            Route::post('manual/deactivate/{code}', 'deactivate')->name('manual.deactivate');
        });
    });

    // PAYMENT SYSTEM
    Route::name('deposit.')->controller(DepositController::class)->prefix('payment')->group(function () {
        Route::get('/', 'deposit')->name('list');
        Route::get('pending', 'pending')->name('pending');
        Route::get('rejected', 'rejected')->name('rejected');
        Route::get('approved', 'approved')->name('approved');
        Route::get('successful', 'successful')->name('successful');
        Route::get('failed', 'failed')->name('failed');
        Route::get('details/{id}', 'details')->name('details');

        Route::post('reject', 'reject')->name('reject');
        Route::post('approve/{id}', 'approve')->name('approve');
    });

    /**
     * Settings & Configuration Routes
     */
    Route::name('setting.')->prefix('setting')->group(function () {

        Route::get('business', [SettingController::class, 'index'])->name('index');
        Route::post('business', [SettingController::class, 'businessInfoUpdate']);

        Route::get('system-configuration', [SettingController::class, 'systemConfiguration'])->name('system.configuration');
        Route::post('system-configuration', [SettingController::class, 'systemConfigurationSubmit']);

        Route::get('logo-icon', [SettingController::class, 'logoIcon'])->name('logo.icon');
        Route::post('logo-icon', [SettingController::class, 'logoIconUpdate']);

        Route::get('currency', [SettingController::class, 'currency'])->name('currency');
        Route::post('currency', [SettingController::class, 'currencyUpdate']);

        Route::any('seo-manager', SeoManagerController::class)->name('seo');

        /**
         * Notification Settings Routes
         */
        Route::name('notification.')->controller(NotificationController::class)->prefix('notification')->group(function () {
            // Template Setting
            Route::get('global', 'global')->name('global');
            Route::post('global/update', 'globalUpdate')->name('global.update');
            Route::get('templates', 'templates')->name('templates');
            Route::get('template/edit/{id}', 'templateEdit')->name('template.edit');
            Route::post('template/update/{id}', 'templateUpdate')->name('template.update');

            // Email Setting
            Route::get('email', 'emailSetting')->name('email');
            Route::post('email', 'emailSettingUpdate');
            Route::post('email/test', 'emailTest')->name('email.test');

            // SMS Setting
            Route::get('sms', 'smsSetting')->name('sms');
            Route::post('sms', 'smsSettingUpdate');
            Route::post('sms/test', 'smsTest')->name('sms.test');
        });

        /**
         * Language Settings Routes
         */
        Route::resource('languages', LanguageController::class)->except(['create', 'show', 'edit']);
        Route::get('translations', [LanguageController::class, 'translations'])->name('translations.index');
        Route::post('translations', [LanguageController::class, 'addTranslation'])->name('translations.store');
        Route::delete('translations', [LanguageController::class, 'removeTranslation'])->name('translations.destroy');
        Route::post('translations/update', [LanguageController::class, 'updateTranslation'])->name('translations.update');
    });

    /**
     * *********************************************
     * Frontend Manager Routes
     * *********************************************
     */

    // Social Link Settings
    Route::resource('social-links', SocialLinkController::class);

    // Blog Page Manager
    Route::resource('blogs', BlogController::class);
    Route::resource('blog-categories', BlogCategoryController::class)
        ->except(['create', 'show', 'edit'])
        ->parameter('blog-categories', 'blogCategory');

    // Gallery Manager
    Route::resource('galleries', GalleryController::class);
    Route::resource('gallery-images', GalleryImageController::class)->parameter('gallery-images', 'galleryImage');

    Route::name('frontend.')->prefix('frontend')->group(function () {

        /**
         *  Theme routes
         */
        Route::get('footer', [ThemeController::class, 'footerInfo'])->name('footer.info');
        Route::post('footer', [ThemeController::class, 'updateFooterInfo']);

        Route::get('footer/quick-links', [ThemeController::class, 'footerQuickLinks'])->name('footer.quick-links');
        Route::post('footer/quick-links', [ThemeController::class, 'addFooterQuickLink'])->name('footer.quick-links.add');
        Route::put('footer/quick-links/{menu}', [ThemeController::class, 'updateFooterQuickLinks'])->name('footer.quick-links.update');

        Route::get('preloader', [ThemeController::class, 'preloader'])->name('preloader');
        Route::post('preloader', [ThemeController::class, 'preloaderUpdate']);

        Route::get('web/appearence', [ThemeController::class, 'colorAppearence'])->name('web.appearence');
        Route::post('web/appearence', [ThemeController::class, 'colorAppearenceUpdate']);

        Route::get('breadcrumb', [ThemeController::class, 'breadcrumb'])->name('breadcrumb');
        Route::post('breadcrumb', [ThemeController::class, 'breadcrumbUpdate']);

        Route::get('/menu-settings', [MenuSettings::class, 'index'])->name('menu-settings');
        Route::post('/menu-settings/save', [MenuSettings::class, 'update'])->name('menu-settings.save');
    });

    /**
     * FAQ manage routes
     */
    Route::get('faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::post('faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::put('faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    /**
     * Custom page routes
     */
    Route::resource('custom-page', CustomPageController::class)->parameter('custom-page', 'page');

    /**
     * Announcement Popup routes
     */
    Route::get('popup/types', [AnnouncementPopupController::class, 'types'])->name('popup.types');
    Route::put('popup/status/{popup}', [AnnouncementPopupController::class, 'status'])->name('popup.status');
    Route::resource('popups', AnnouncementPopupController::class);

    Route::name('home-page.')->prefix('home-page')->group(function () {
        Route::redirect('/', '/admin/home-page/theme');

        // Homepage setup routes
        Route::get('theme', [ThemeSetupController::class, 'index'])->name('theme');
        Route::post('theme', [ThemeSetupController::class, 'updateChoice']);
        Route::get('theme/version/{version}', [ThemeSetupController::class, 'bannerVersion'])->name('theme.version');
        Route::post('theme/version/{version}', [ThemeSetupController::class, 'saveBannerVersion']);

        /**
         * Home section routes
         */
        Route::name('section.')->prefix('section')->group(function () {
            Route::get('/customize', [SectionSetupController::class, 'index'])->name('customize');
            Route::post('/customize', [SectionSetupController::class, 'saveCustomization']);

            Route::get('/intro', [SectionSetupController::class, 'sectionIntro'])->name('intro');
            Route::any('/room', [SectionSetupController::class, 'sectionRoom'])->name('room');
            Route::any('/service', [SectionSetupController::class, 'sectionService'])->name('service');
            Route::any('/video', [SectionSetupController::class, 'sectionVideo'])->name('video');
            Route::any('/package', [SectionSetupController::class, 'sectionPackage'])->name('package');
            Route::any('/facility', [SectionSetupController::class, 'sectionFacility'])->name('facility');
            Route::any('/testimonial', [SectionSetupController::class, 'sectionTestimonial'])->name('testimonial');
            Route::any('/faq', [SectionSetupController::class, 'sectionFaq'])->name('faq');
        });

        Route::post('intro/save', [SectionSetupController::class, 'saveIntro'])->name('intro.save');
        Route::post('intro/counter', [SectionSetupController::class, 'addCounter'])->name('intro.counter');
        Route::put('intro/counter', [SectionSetupController::class, 'updateCounter']);
        Route::delete('intro/counter', [SectionSetupController::class, 'removeCounter']);

        // Slider + Facility + Testimonial + Brand resource routes
        Route::resource('brands', BrandController::class)->except(['create', 'edit', 'show']);
        Route::resource('sliders', SliderController::class)->except(['create', 'edit', 'show']);
        Route::resource('facilities', FacilityController::class)->except(['index', 'create', 'edit', 'show']);
        Route::resource('packages', PackageController::class)->except(['index', 'create', 'edit', 'show']);
        Route::resource('testimonials', TestimonialController::class)->only(['store', 'update', 'destroy']);
    });

    /**
     * Report Routes
     */
    Route::controller(ReportController::class)->group(function () {
        Route::get('report/login/history', 'loginHistory')->name('report.login.history');
        Route::get('report/login/ipHistory/{ip}', 'loginIpHistory')->name('report.login.ipHistory');
        Route::get('report/notification/history', 'notificationHistory')->name('report.notification.history');
        Route::get('report/email/detail/{id}', 'emailDetails')->name('report.email.details');
        Route::get('report/booking-actions', 'bookingActionHistory')->name('report.booking.history');
        Route::get('report/payments/received/history', 'paymentsReceived')->name('report.payments.received');
        Route::get('report/payment/returned/history', 'paymentReturned')->name('report.payments.returned');
    });

    /**
     *  Admin Support Ticket Routes
     */
    Route::controller(SupportTicketController::class)->group(function () {
        Route::get('tickets', 'tickets')->name('ticket');
        Route::get('tickets/pending', 'pendingTicket')->name('ticket.pending');
        Route::get('tickets/closed', 'closedTicket')->name('ticket.closed');
        Route::get('tickets/answered', 'answeredTicket')->name('ticket.answered');
        Route::get('tickets/view/{id}', 'ticketReply')->name('ticket.view');
        Route::post('ticket/reply/{id}', 'replyTicket')->name('ticket.reply');
        Route::get('ticket/download/{ticket}', 'ticketDownload')->name('ticket.download');
        Route::post('ticket/delete/{id}', 'ticketDelete')->name('ticket.delete');
    });

    // Plugin/Extension Manage Routes
    Route::controller(ExtensionController::class)->group(function () {
        Route::get('extensions', 'index')->name('extensions.index');
        Route::post('extensions/update/{id}', 'update')->name('extensions.update');
        Route::post('extensions/status/{id}', 'status')->name('extensions.status');
    });

    /**
     * ***********************************************
     * System & Maintenance Routes
     * ***********************************************
     */
    Route::controller(SystemController::class)->prefix('system')->name('system.')->group(function () {
        // Custom CSS
        Route::get('custom-css', 'customCss')->name('custom.css');
        Route::post('custom-css', 'customCssSubmit');

        // Cookie Related
        Route::get('cookie', 'cookie')->name('cookie');
        Route::post('cookie', 'cookieSubmit');

        // Maintenance related
        Route::get('maintenance-mode', 'maintenanceMode')->name('maintenance.mode');
        Route::post('maintenance-mode', 'maintenanceModeSubmit');

        // Server Related
        Route::get('server-info', 'systemServerInfo')->name('server.info');
        Route::get('optimize', 'optimize')->name('optimize');
        Route::get('optimize-clear', 'optimizeClear')->name('optimize.clear');
    });
});

/*

Route::middleware('admin')->group(function () {


    //Extra Services
    Route::controller('ExtraServiceController')->name('extra_services.')->prefix('extra-service')->group(function () {
        Route::get('', 'index')->name('all');
        Route::post('save/{id?}', 'save')->name('save');
        Route::post('update/{id}', 'update')->name('update');
    });




    // Language Manager
    Route::controller('LanguageController')->group(function () {
        Route::get('/language', 'langManage')->name('language.manage');
        Route::post('/language', 'langStore')->name('language.manage.store');
        Route::post('/language/delete/{id}', 'langDelete')->name('language.manage.delete');
        Route::post('/language/update/{id}', 'langUpdate')->name('language.manage.update');
        Route::get('/language/edit/{id}', 'langEdit')->name('language.key');
        Route::post('/language/import', 'langImport')->name('language.import.lang');
        Route::post('language/store/key/{id}', 'storeLanguageJson')->name('language.store.key');
        Route::post('language/delete/key/{id}', 'deleteLanguageJson')->name('language.delete.key');
        Route::post('language/update/key/{id}', 'updateLanguageJson')->name('language.update.key');
    });

    // SEO
    Route::get('seo', 'FrontendController@seoEdit')->name('seo');


    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {
        Route::controller('FrontendController')->group(function () {
            Route::get('templates', 'templates')->name('templates');
            Route::post('templates', 'templatesActive')->name('templates.active');
            Route::get('frontend-sections/{key}', 'frontendSections')->name('sections');
            Route::post('frontend-content/{key}', 'frontendContent')->name('sections.content');
            Route::get('frontend-element/{key}/{id?}', 'frontendElement')->name('sections.element');
            Route::post('remove/{id}', 'remove')->name('remove');
        });

        // Page Builder
        Route::controller('PageBuilderController')->group(function () {
            Route::get('manage-pages', 'managePages')->name('manage.pages');
            Route::post('manage-pages', 'managePagesSave')->name('manage.pages.save');
            Route::post('manage-pages/update', 'managePagesUpdate')->name('manage.pages.update');
            Route::post('manage-pages/delete/{id}', 'managePagesDelete')->name('manage.pages.delete');
            Route::get('manage-section/{id}', 'manageSection')->name('manage.section');
            Route::post('manage-section/{id}', 'manageSectionUpdate')->name('manage.section.update');
        });
    });
});
*/
