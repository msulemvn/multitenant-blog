<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Welcome to Blog API']);
});

Route::get('/version', function () {
    return response()->json(['version' => app()->version()]);
});
