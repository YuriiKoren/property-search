<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;

Route::get('/', function () {
    return view('welcome');
});

// API routes
Route::get('/api/properties/search', [PropertyController::class, 'search']);
