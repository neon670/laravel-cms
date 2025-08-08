<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\Cors;



Route::apiResource('posts', PostController::class)->middleware(Cors::class);
Route::apiResource('dashboard', DashboardController::class)->middleware(Cors::class);