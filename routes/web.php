<?php

use App\Http\Controllers\CgsoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CgsoController::class, 'index']);
Route::get('/about', [CgsoController::class, 'indexAbout']);
Route::get('/system', [CgsoController::class, 'indexSystem']);
Route::get('/accomplishment', [CgsoController::class, 'indexAccomplishment']);
Route::get('/contactus', [CgsoController::class, 'indexContactUs']);

