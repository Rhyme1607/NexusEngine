<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;

Route::get('/nexusengine-api', [ProfileController::class, 'apiProfile']);
Route::get('/products', [ProductController::class, 'index']);
