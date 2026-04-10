<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
});

Route::get('/login', function () {
    return view('page.login');
});

Route::get('/signup', function () {
    return view('page.register');
});