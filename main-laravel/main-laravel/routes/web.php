<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::domain('da.adlynk.in')->group(function () {
    Route::get('/', [App\Http\Controllers\Caller\LoginController::class, 'index']);
    Route::get('login', [App\Http\Controllers\Caller\LoginController::class, 'index'])->name('login');
    Route::post('login', [App\Http\Controllers\Caller\LoginController::class, 'validateUser']);
    Route::get('login/{driver}/start', [App\Http\Controllers\Caller\LoginController::class, 'redirectToProvider']);
    Route::any('login/{driver}/callback', [App\Http\Controllers\Caller\LoginController::class, 'handleProviderCallback']);
    Route::any('logout', [App\Http\Controllers\Caller\LoginController::class, 'Logout']);
    Route::middleware(['auth:web'])->group(function () {
    });
});

// Routes for localhost development
Route::get('/', [App\Http\Controllers\Caller\LoginController::class, 'index']);
Route::get('login', [App\Http\Controllers\Caller\LoginController::class, 'index'])->name('login');
Route::post('login', [App\Http\Controllers\Caller\LoginController::class, 'validateUser']);
Route::get('login/{driver}/start', [App\Http\Controllers\Caller\LoginController::class, 'redirectToProvider']);
Route::any('login/{driver}/callback', [App\Http\Controllers\Caller\LoginController::class, 'handleProviderCallback']);
Route::any('logout', [App\Http\Controllers\Caller\LoginController::class, 'Logout']);
Route::middleware(['auth:web'])->group(function () {
});

// Calendar page route (Task 3)
Route::get('/html-page', function () {
    return view('calendar');
});

// Signup routes
Route::get('/signup', function () {
    return view('caller.auth.signup');
})->name('signup');

Route::post('/signup', function () {
    // Handle signup logic here
    return redirect('/')->with('success', 'Account created successfully!');
});
