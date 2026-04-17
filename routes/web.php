<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $nome = "Luca";
    $cognome = "Giampieri";
    $corso = "Boolean";

    return view('home', compact('nome', 'cognome', 'corso'));

})->name("home");

Route::get('/php', function () {
    return view('php');
}) -> name("php");

Route::get('/laravel', function () {
    return view('laravel');
}) -> name("laravel");

Route::get('/nothing', function () {
    return view('nothing');
}) -> name("nothing");
