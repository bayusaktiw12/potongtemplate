<?php

use App\Http\Controllers\Backend\DashboarBackendController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeFrontendController;
use App\Http\Controllers\Frontend\NewsFrontendController;
use App\Http\Controllers\Frontend\AboutFrontendController;
use App\Http\Controllers\Backend\DashboardBackendController;

// Route Frontend
Route::get('/', [HomeFrontendController::class, 'index']);

Route::get('/about',  [AboutFrontendController::class, 'index']);

Route::get('/news',  [NewsFrontendController::class, 'index']);

// Route Backend
Route::get('adminpanel/dashboard', [DashboardBackendController::class, 'index']);