<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/{any}', function () {
    return view('storefront');
})->where('any', '.*');

Route::get('/nexusengine', [ProfileController::class, 'showProfile']);
