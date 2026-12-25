<?php

use App\Http\Middleware\AllowRegistration;
use App\Http\Middleware\CheckStatus;
use App\Http\Middleware\LanguageMiddleware;
use App\Http\Middleware\MaintenanceMode;
use App\Http\Middleware\RedirectIfAdmin;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RedirectIfNotAdmin;
use App\Http\Middleware\RedirectIfNotReceptionist;
use App\Http\Middleware\RedirectIfReceptionist;
use App\Http\Middleware\RegistrationStep;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')
                ->prefix('ipn')
                ->name('ipn.')
                ->group(base_path('routes/ipn.php'));

            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', 'maintenance'])
                ->prefix('receptionist')
                ->name('receptionist.')
                ->group(base_path('routes/receptionist.php'));

            Route::middleware(['web', 'maintenance'])
                ->prefix('user')
                ->group(base_path('routes/user.php'));

            // Registered last because web.php ends with a catch-all page route.
            Route::middleware(['web', 'maintenance'])
                ->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'ipn*',
        ]);

        $middleware->web(append: [LanguageMiddleware::class]);

        $middleware->redirectGuestsTo(fn () => route('user.login'));

        $middleware->alias([
            'guest' => RedirectIfAuthenticated::class,
            'admin' => RedirectIfNotAdmin::class,
            'admin.guest' => RedirectIfAdmin::class,
            'receptionist' => RedirectIfNotReceptionist::class,
            'receptionist.guest' => RedirectIfReceptionist::class,
            'regStatus' => AllowRegistration::class,
            'checkStatus' => CheckStatus::class,
            'regComplete' => RegistrationStep::class,
            'maintenance' => MaintenanceMode::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
