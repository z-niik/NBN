<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('layouts.main2');
});
Route::get('/consultants', function () {
    return view('pages.consultants',['name' => 'consultants']);
});
Route::get('/about', function () {
    return view('pages.about',['name' => 'about']);
});
Route::get('/investment', function () {
    return view('pages.investment',['name' => 'investment']);
});
Route::get('/services', function () {
    return view('pages.services',['name' => 'services']);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Route::get('/admin/login', function () {
    //     return view('filament.pages.auth.login-page');
    // })->name('adminlogin');
});
