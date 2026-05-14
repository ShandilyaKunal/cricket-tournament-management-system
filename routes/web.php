<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\MatchFixtureController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\SquadController;
use App\Http\Controllers\FranchiseController;
use App\Http\Controllers\FranchiseAuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// ✅ Home Page
Route::get('/', [HomeController::class, 'index']);

// ✅ Login Selection
Route::get('/login-select', function () {
    return view('login_select');
});

// ✅ User Login
Route::get('/user-login', function () {
    return view('auth.login');
})->name('user.login');

// ✅ Franchise Login
Route::get('/team-login', function () {
    return view('franchise.login');
})->name('team.login');

/*
|--------------------------------------------------------------------------
| USER AUTH (DEFAULT LARAVEL)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->group(function () {

    Route::resource('tournaments', TournamentController::class);

    // 👉 Optional (remove later if using franchise only)
    Route::resource('teams', TeamController::class)->except(['create','store']);

    Route::resource('matches', MatchFixtureController::class);
    Route::post('/score/{match}', [ScoreController::class, 'update'])->name('score.update');

    Route::get('/generate-fixtures/{id}', [MatchFixtureController::class,'generateTournamentMatches'])
        ->name('generate.fixtures');

    Route::get('/generate-matches/{id}', [MatchFixtureController::class,'generateTournamentMatches'])
        ->name('generate.matches');

    Route::get('/matches/{id}/edit', [MatchFixtureController::class, 'edit'])->name('matches.edit');
    Route::post('/matches/{id}/update', [MatchFixtureController::class, 'update'])->name('matches.update');

    Route::get('/franchise', [App\Http\Controllers\FranchiseController::class, 'index'])
        ->name('franchises.index');
});

/*
|--------------------------------------------------------------------------
| FRANCHISE AUTH
|--------------------------------------------------------------------------
*/

Route::get('/franchise/register', [FranchiseController::class, 'create'])->name('franchise.register');
Route::post('/franchise/register', [FranchiseController::class, 'store']);

Route::get('/franchise/login', [FranchiseAuthController::class, 'showLogin']);
Route::post('/franchise/login', [FranchiseAuthController::class, 'login']);

Route::get('/franchise/logout', [FranchiseAuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| FRANCHISE PROTECTED ROUTES 🔐
|--------------------------------------------------------------------------
*/

Route::middleware(['franchise.auth'])->group(function () {

    Route::get('/franchise/dashboard', [FranchiseAuthController::class, 'dashboard']);

    // ✅ Player Management
    Route::get('/team/{team_id}/players', [PlayerController::class, 'index'])->name('players.index');

    Route::get('/team/{team_id}/players/create', [PlayerController::class, 'create'])->name('players.create');

    Route::post('/team/{team_id}/players', [PlayerController::class, 'store'])->name('players.store');

    Route::get('/squad', [SquadController::class, 'squadPage'])->name('squad.select');

    Route::post('/squad/save', [PlayerController::class, 'saveSquad'])->name('squad.save');


});

/*
|--------------------------------------------------------------------------
| AUTH FILE
|--------------------------------------------------------------------------
*/
Route::post('/tournament/join', [App\Http\Controllers\TournamentController::class, 'join'])
    ->name('tournament.join');
Route::delete('/tournament/{id}', [TournamentController::class, 'destroy'])->name('tournament.destroy');
Route::get('/franchises', [FranchiseController::class, 'index'])->name('franchise.index');
Route::delete('/franchise/{id}', [FranchiseController::class, 'destroy'])->name('franchise.delete');
Route::get('/get-players/{tournamentId}', [SquadController::class, 'getPlayers']);
Route::post('/franchise/approve/{id}', [FranchiseController::class, 'approve'])
    ->name('franchise.approve');

/*
|--------------------------------------------------------------------------
| 🏏 LIVE SCORING SYSTEM ROUTES
|--------------------------------------------------------------------------
*/

// 🔴 Live scoring page (main UI)
Route::get('/score/{match_id}', [ScoreController::class, 'index'])
    ->name('score.live');

// 🎯 Ball-by-ball entry (AJAX)
Route::post('/ball/{match_id}', [ScoreController::class, 'ballStore'])
    ->name('ball.store');

// 🔄 Live data fetch (AUTO REFRESH AJAX)
Route::get('/live-data/{match_id}', [ScoreController::class, 'liveData'])
    ->name('score.liveData');
Route::get('/live-data/{match_id}', [ScoreController::class, 'liveData']);
// 📊 Full scorecard page (IPL style)
Route::get('/scorecard/{match_id}', [ScoreController::class, 'scorecard'])
    ->name('score.card');

// 🔁 Reset match (optional admin feature)
Route::post('/score/reset/{match_id}', [ScoreController::class, 'reset'])
    ->name('score.reset');
Route::get('/match/control/{id}', [MatchFixtureController::class, 'control'])->name('match.control');
Route::post('/match/control/{id}', [MatchFixtureController::class, 'updateControl'])->name('match.control.update');
Route::post('/start-match/{match_id}', [ScoreController::class, 'startMatch'])->name('match.start');


require __DIR__.'/auth.php';