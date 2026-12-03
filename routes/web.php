<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response('LARAVEL ROUTING IS WORKING', 200);
});