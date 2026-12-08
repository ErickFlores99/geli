<?php

use Illuminate\Support\Facades\Route;

// Zona Pública
Route::name('public.')->group(function () {
    Route::get('/', function () {
        return view('public.home');
    })->name('home');
});

// Zona Administrativa
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});