<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index'); 
});

Route::get('/boots', function () {
  return view('boots'); 
});
