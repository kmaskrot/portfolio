<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'app');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
