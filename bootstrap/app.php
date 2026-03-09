<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(\App\Http\Middleware\TrustProxies::class);
        $middleware->alias([
            'resolve.organization' => \App\Http\Middleware\ResolveOrganization::class,
            'resolve.event'        => \App\Http\Middleware\ResolveEvent::class,
            'record.page.access' => \App\Http\Middleware\RecordPageAccess::class,

            'admin'        => \App\Http\Middleware\AdminMiddleware::class,
            'tenant.admin' => \App\Http\Middleware\TenantAdminMiddleware::class,
            'tenant.staff' => \App\Http\Middleware\TenantStaffMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
