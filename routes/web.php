<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        "nome" => "Luca",
        "cognome" => "Giampieri",
        "corso" => "Boolean",
    ]);
});
