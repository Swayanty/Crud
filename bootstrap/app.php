<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAge;
use App\Http\Middleware\CheckCity;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
// http://127.0.0.1:8000/?age=20
        // Add global middleware 
        // $middleware->append([
        //      CheckAge::class,
        // ]);
        // group middleware
       $middleware->appendToGroup('check',[
        CheckAge::class,
        CheckCity::class
       ]);

        // SINGLE / NAMED MIDDLEWARE
        $middleware->alias([
            'agecheck'  => CheckAge::class,
            'checkcity' => CheckCity::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
