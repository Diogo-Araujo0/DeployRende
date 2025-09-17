<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Página inicial';
});

Route::get('/teste', function () {
    return view('teste');
});