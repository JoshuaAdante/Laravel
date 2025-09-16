<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Profile routes
Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');

// Route for the profile submission form
Route::get('/submit-form', function () {
    return view('submitform');
})->name('submit.form');

// Catch-all route for SPA (keep this at the bottom)
Route::get('/{any?}', function () {
    return view('welcome');
})->where('any', '^(?!api).*$');