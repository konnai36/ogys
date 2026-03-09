<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\PortalController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventDayPageController;
use App\Http\Controllers\EventDayAdminPageController;
use App\Http\Controllers\ReservationController;

use App\Http\Controllers\Auth\LineAuthController;

use App\Http\Controllers\Admin\LoginLogController;
use App\Http\Controllers\Admin\AuditLogController;

use App\Http\Controllers\TenantAdminController;
use App\Http\Controllers\EventAdminController;
use App\Http\Controllers\Admin\AdminReservationOverviewController;

/*
|--------------------------------------------------------------------------
| OGYS Web Routes
|--------------------------------------------------------------------------
| Structure
|
| System Admin
|   /admin/*
|
| Tenant
|   /{org}
|
| Tenant Admin
|   /{org}/admin
|
| Event
|   /{org}/{event}
|
| Event Admin
|   /{org}/{event}/admin
|
| Event Day
|   /{org}/{event}/{date}
|
*/


/*
|--------------------------------------------------------------------------
| LINE AUTH
|--------------------------------------------------------------------------
*/

Route::get('/auth/line/redirect', [LineAuthController::class, 'redirect'])
    ->name('line.redirect');

Route::get('/auth/line/callback', [LineAuthController::class, 'callback'])
    ->name('line.callback');


/*
|--------------------------------------------------------------------------
| LOGIN → LINE
|--------------------------------------------------------------------------
*/

Route::get('/login', function (Request $request) {

    $referer = $request->headers->get('referer');

    if ($referer) {
        $request->session()->put('url.intended', $referer);
    }

    return redirect()->route('line.redirect');

})->name('login');


/*
|--------------------------------------------------------------------------
| AUTH REQUIRED
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | SYSTEM PORTAL
    |--------------------------------------------------------------------------
    */

    Route::get('/', [PortalController::class, 'index'])
        ->name('portal.index');


    /*
    |--------------------------------------------------------------------------
    | SYSTEM ADMIN (近内さん専用)
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')
        ->middleware('admin')
        ->group(function () {

        Route::get('/login-logs', [LoginLogController::class, 'index'])
            ->name('admin.login-logs.index');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('admin.audit-logs.index');

        Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])
            ->name('admin.audit-logs.show');

        Route::get('/reservations-overview', [AdminReservationOverviewController::class, 'index'])
            ->name('admin.reservations_overview');

    });



    /*
    |--------------------------------------------------------------------------
    | TENANT
    |--------------------------------------------------------------------------
    */

    Route::prefix('{org}')
        ->where(['org' => '[a-z0-9\-]+'])
        ->middleware('resolve.organization')
        ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | TENANT HOME
        |--------------------------------------------------------------------------
        */

        Route::get('/', [PortalController::class, 'orgHome'])
            ->name('portal.org');


        /*
        |--------------------------------------------------------------------------
        | TENANT ADMIN
        |--------------------------------------------------------------------------
        */

        Route::prefix('admin')
            ->name('tenant.admin.')
            ->middleware('tenant.admin')
            ->group(function () {
                Route::get('/', [TenantAdminController::class, 'index'])
                    ->name('index');

                Route::get('/login-logs', [LoginLogController::class, 'tenantIndex'])
                    ->name('login-logs.index');

                Route::get('/audit-logs', [AuditLogController::class, 'tenantIndex'])
                    ->name('audit-logs.index');

                Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'tenantShow'])
                    ->name('audit-logs.show');
            });

        /*
        |--------------------------------------------------------------------------
        | EVENT
        |--------------------------------------------------------------------------
        */

        Route::prefix('{event}')
            ->where(['event' => '[a-z0-9\-]+'])
            ->middleware('resolve.event')
            ->group(function () {


            /*
            |--------------------------------------------------------------------------
            | EVENT INFO
            |--------------------------------------------------------------------------
            */

            Route::get('/info', [EventController::class, 'info'])
                ->name('event.info');


            /*
            |--------------------------------------------------------------------------
            | EVENT HOME
            |--------------------------------------------------------------------------
            */

            Route::get('/', [EventController::class, 'home'])
                ->name('event.home');


            /*
            |--------------------------------------------------------------------------
            | EVENT ADMIN
            |--------------------------------------------------------------------------
            */

            Route::get('/admin', [EventAdminController::class, 'index'])
                ->middleware('tenant.admin')
                ->name('event.admin');


            /*
            |--------------------------------------------------------------------------
            | EVENT DAY PAGE
            |--------------------------------------------------------------------------
            */

            Route::get('/{date}', [EventDayPageController::class, 'show'])
                ->where('date', '\d{4}-\d{2}-\d{2}')
                ->name('eventday.show');


            /*
            |--------------------------------------------------------------------------
            | CREATE RESERVATION
            |--------------------------------------------------------------------------
            */

            Route::post('/{date}/reserve', [ReservationController::class, 'store'])
                ->where('date', '\d{4}-\d{2}-\d{2}')
                ->name('reserve.store');


            /*
            |--------------------------------------------------------------------------
            | UPDATE RESERVATION
            |--------------------------------------------------------------------------
            */

            Route::put('/{date}/reserve/{reservation}', [ReservationController::class, 'update'])
                ->name('reserve.update');


            /*
            |--------------------------------------------------------------------------
            | DELETE RESERVATION
            |--------------------------------------------------------------------------
            */

            Route::delete('/{date}/reserve/{reservation}', [ReservationController::class, 'destroy'])
                ->name('reserve.destroy');


            /*
            |--------------------------------------------------------------------------
            | PICKUP TOGGLE
            |--------------------------------------------------------------------------
            */

            Route::post(
                '/{date}/reservations/{reservation}/toggle-pickup',
                [ReservationController::class, 'togglePickup']
            )
            ->where('date', '\d{4}-\d{2}-\d{2}')
            ->name('reserve.togglePickup');


            /*
            |--------------------------------------------------------------------------
            | EVENT DAY ADMIN (当日スタッフ)
            |--------------------------------------------------------------------------
            */

            Route::get('/{date}/admin', [EventDayAdminPageController::class, 'show'])
                ->middleware('tenant.staff')
                ->name('eventday.admin');

        });

    });

});