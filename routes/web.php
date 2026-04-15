<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.loading.loading');
})->name('loading');
 
// Home portfolio — destination setelah loading selesai
Route::get('/home', function () {
    return view('page.home.home');
})->name('home');