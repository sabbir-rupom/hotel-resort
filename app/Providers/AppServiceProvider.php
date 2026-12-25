<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\BookingRequest;
use App\Models\Deposit;
use App\Models\Language;
use App\Models\Menu;
use App\Models\Popup;
use App\Models\SocialLink;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use stdClass;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $this->shareLazily();
        $this->registerViewComposers();

        if ($this->app->runningInConsole()) {
            return;
        }

        try {
            if ((gs()->force_ssl ?? false) && ! $this->app->environment('local', 'testing')) {
                URL::forceScheme('https');
            }
        } catch (\Throwable) {
            // Database may not be migrated yet during initial setup.
        }
    }

    private function shareLazily(): void
    {
        $shared = null;

        View::composer('*', function ($view) use (&$shared) {
            if ($shared === null) {
                try {
                    $shared = [
                        'general' => Schema::hasTable('settings') ? gs() : new stdClass,
                        'language' => Schema::hasTable('languages')
                            ? Cache::remember('all_languages', 3600, fn () => Language::all())
                            : collect(),
                        'emptyMessage' => 'No data found',
                        'home' => Schema::hasTable('home_settings') ? homeSetting('all') : new stdClass,
                        'quickLinks' => Schema::hasTable('menus') ? Menu::footerQuickLinks(currentLang()) : [],
                    ];
                } catch (\Throwable) {
                    $shared = [
                        'general' => new stdClass,
                        'language' => collect(),
                        'emptyMessage' => 'No data found',
                        'home' => new stdClass,
                        'quickLinks' => [],
                    ];
                }
            }

            $view->with($shared);
        });
    }

    private function registerViewComposers(): void
    {
        View::composer('admin.layouts.partials.sidenav', fn ($view) => $view->with([
            'bannedUsersCount' => User::banned()->count(),
            'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
            'mobileUnverifiedUsersCount' => User::mobileUnverified()->count(),
            'pendingTicketCount' => SupportTicket::whereIn('status', [0, 2])->count(),
            'pendingDepositsCount' => Deposit::pending()->count(),
            'bookingRequestCount' => BookingRequest::initial()->count(),
        ]));

        View::composer('receptionist.partials.sidenav', fn ($view) => $view->with([
            'pendingDepositsCount' => Deposit::pending()->count(),
            'bookingRequestCount' => BookingRequest::initial()->count(),
        ]));

        View::composer('admin.layouts.partials.topnav', function ($view) {
            $unreadQuery = AdminNotification::where('read_status', 0);

            $view->with([
                'adminNotifications' => (clone $unreadQuery)->with('user')->latest('id')->take(10)->get(),
                'adminNotificationCount' => (clone $unreadQuery)->count(),
            ]);
        });

        View::composer('frontend.layouts.master', function ($view) {
            try {
                $view->with([
                    'socialLinks' => Schema::hasTable('social_links') ? SocialLink::getAll() : collect(),
                    'popups' => Schema::hasTable('popups') ? Popup::where('status', 1)->orderBy('serial')->get() : collect(),
                ]);
            } catch (\Throwable) {
                $view->with([
                    'socialLinks' => collect(),
                    'popups' => collect(),
                ]);
            }
        });
    }
}
