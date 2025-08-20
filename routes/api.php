<?php

use App\Http\Controllers\ClubController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\ApiForceAcceptHeader;

Route::middleware('throttle:200,200')->group(function () {
    Route::middleware([ApiForceAcceptHeader::class])->group(function () {

        Route::get('/players', [PlayerController::class, 'index']);
        Route::post('/players', [PlayerController::class, 'store']);

        Route::get('/players/{id}', action: [PlayerController::class, 'show']);
        Route::get('/player/{name}', action: [PlayerController::class, 'showByName']);
        Route::put('/players/{id}', [PlayerController::class, 'update']);
        Route::delete('/players/{id}', [PlayerController::class, 'destroy']);


        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        // Route::put(uri: '/products', [ProductController::class, 'update']);


        Route::get('/clubs', [ClubController::class, 'index']);
    });
});

Route::get('/perfil/editar', function () {
    return view('change-password');
})->middleware('auth', 'password.confirm');
