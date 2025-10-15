<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GenreController;



Route::get('/', function () {
    return view('welcome');
});


Route:: get('/genres', [GenreController:: class ,'index']);
