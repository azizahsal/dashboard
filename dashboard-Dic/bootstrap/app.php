<?php

use App\Http\Middleware\CheckMenuAccess;
use App\Http\Middleware\CheckCanUpload;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // The scheduled sync:excel job is registered in routes/console.php — this is the only
        // place the schedule is defined (a second ->withSchedule() registration here used to
        // duplicate it under the old 'sync:access' command name, which no longer exists).
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'check.menu.access' => CheckMenuAccess::class,
            'check.can.upload'  => CheckCanUpload::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();