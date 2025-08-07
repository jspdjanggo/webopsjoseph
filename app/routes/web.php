<?php

use Illuminate\Support\Facades\Route;

// Homepage Route: http://localhost:8000/
Route::get('/', function () {
    return view('welcome');
});

// About Page Route: http://localhost:8000/about
Route::get('/about', function () {
    return view('about');
});

Route::get('/projects', function () {
    return view('projects');
});

