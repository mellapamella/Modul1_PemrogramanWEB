<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/intro', function () {
    return view('intro.hello');
});

Route::get('/home', function () {
    return view('product.home');
});

Route::get('/product', function () {
    return view('product.produk');
});

Route::get('/about', function () {
    return view('product.about');
});

Route::get('/contact', function () {
    return view('product.contact');
});