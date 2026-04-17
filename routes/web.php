<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "nome" => "Luca",
        "cognome" => "Giampieri",
        "corso" => "Boolean",
    ]);
});

Route::get('/php', function () {
    return view('php');
});

Route::get('/laravel', function () {
    return view('laravel');
});

Route::get('/nothing', function () {
    return view('nothing');
});
