<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/*
 | MATERI 9 & 11 - Struktur Laravel & Middleware
 | Di Laravel 11+ semua konfigurasi route & middleware dipusatkan di file ini.
 */
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware peran: dipakai di route sebagai ->middleware('role:admin')
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // KF-03: pengguna yang sudah login diarahkan sesuai perannya
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->homeRoute() ?? route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
