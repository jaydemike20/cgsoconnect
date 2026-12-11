<?php

use App\Http\Controllers\CgsoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CgsoController::class, 'index']);
Route::get('/about', [CgsoController::class, 'indexAbout']);

