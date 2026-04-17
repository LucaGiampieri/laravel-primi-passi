<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "nome" => "Luca",
        "cognome" => "Giampieri",
        "corso" => "Boolean",
    ]);
}) -> name("home");

Route::get('/php', function () {
    return view('php');
}) -> name("php");

Route::get('/laravel', function () {
    return view('laravel');
}) -> name("laravel");

Route::get('/nothing', function () {
    return view('nothing');
}) -> name("nothing");
