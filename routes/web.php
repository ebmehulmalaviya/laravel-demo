<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello World';
});
Route::get('/home', function () {
    return ' <h1>This is a home page </h1>';
});
Route::get('/about', function () {
    return 'This is a about page';
});
