<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\MedicalReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TeamController;
use App\Http\Middleware\ApiForceAcceptHeader;
use Laravel\Passport\Http\Middleware\CheckTokenForAnyScope;

Route::middleware(['throttle:200,200', ApiForceAcceptHeader::class])->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});


Route::middleware([
    'throttle:200,200',
    'auth:api',
    CheckTokenForAnyScope::using('user:read')
])->group(function () {

    Route::middleware([ApiForceAcceptHeader::class])->group(function () {

        Route::get('/players', [PlayerController::class, 'index']);
        Route::get('/players/{id}', action: [PlayerController::class, 'show']);
        Route::get('/player/{name}', action: [PlayerController::class, 'showByName']);
        Route::get('/players/{id}/medicalRecord', [PlayerController::class, 'show_medical_report']);
        Route::get('/players/{id}/teams', [PlayerController::class, 'show_player_teams']);

        Route::get('/products', [ProductController::class, 'index']);


        // MEDICAL RECORD
        Route::get('/medical-record', [MedicalReportController::class, 'index']);
        Route::get('/medical-record/{id}', [MedicalReportController::class, 'showById']);
        Route::get('/medical-record/{id}/player', [MedicalReportController::class, 'show_medical_player']);

        // GAMES
        Route::get('/games', [GamesController::class, 'index']);
        Route::get('/games/{id}', [GamesController::class, 'showById']);
        Route::get('/games/{id}/team', [GamesController::class, 'show_team_by_id']);

        // TEAMS
        Route::get('/teams', [TeamController::class, 'index']);
        Route::get('/teams/{id}/games', [TeamController::class, 'showGames']);
        Route::get('/teams/{id}', [TeamController::class, 'showById']);

        Route::get('/clubs', [ClubController::class, 'index']);

        // TEAMS WITH GAMES
        Route::get('/teamswithgames/{id?}', [TeamController::class, 'show_teams_with_games']);
        Route::get('/teamswithgames-last_game/{id}/latest_game', [TeamController::class, 'show_teams_latest_game']);

        Route::get('/teams/{id}/players', [TeamController::class, 'show_team_players']);
    });
});

Route::middleware([
    'throttle:200,200',
    'auth:api',
    CheckTokenForAnyScope::using('user:all')
])->group(function () {

    Route::middleware([ApiForceAcceptHeader::class])->group(function () {

        Route::post('/players', [PlayerController::class, 'store']);

        Route::put('/players/{id}', [PlayerController::class, 'update']);
        Route::delete('/players/{id}', [PlayerController::class, 'destroy']);
        // Route::put(uri: '/products', [ProductController::class, 'update']);

        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::post('/products', [ProductController::class, 'store']);

        Route::post('/teams', [TeamController::class, 'store']);
        Route::put('/teams/{id}', [TeamController::class, 'update']);
        Route::delete('/teams/{id}', [TeamController::class, 'destroy']);
    });
});

Route::get('/perfil/editar', function () {
    return view('change-password');
})->middleware('auth', 'password.confirm');
