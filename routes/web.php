<?php

use Illuminate\Support\Facades\Route;

/* Route::view('/', 'welcome')->name('home'); */
Route::get('/', fn () => view('welcome'));
