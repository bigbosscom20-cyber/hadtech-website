<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/beranda', function () {
    // return 'Hello World';
    return view('user.beranda');
});

Route::get('/tentang', function () {
    // return 'Hello World';
    return view('user.tentang');
});
    
Route::get('/produk', function () {
    // return 'Hello World';
    return view('user.produk');
});

Route::get('/promo', function () {
    // return 'Hello World';
    return view('user.promo');
});

Route::get('/kontak', function () {
    // return 'Hello World';
    return view('user.kontak');
});