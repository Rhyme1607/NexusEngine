<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('storefront');
});

Route::get('/viserx', [ProfileController::class, 'showProfile']);
