<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Route::get('/', function () {
//     return view('welcome');
// });

//

Route::middleware(['auth'])->group(function () {
    
    Route::get('home', function () {
        return view('pages.dashboard');
    })->name('home');

    Route::post('/logout', function () {
    Auth::logout();

    return redirect()->route('login');
})->name('logout');
});
