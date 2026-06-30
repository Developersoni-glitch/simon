<?php

use App\Http\Controllers\landing\ProductController;
use Illuminate\Support\Facades\Route;

// Product pages - basic landing style
Route::get('/warning-tapes', [ProductController::class, 'warning_tapes']);
Route::get('/warning-mats', [ProductController::class, 'warning_mats']);
Route::get('/caution-tapes', [ProductController::class, 'caution_tapes']);
Route::get('/barricade-tapes', [ProductController::class, 'barricade_tapes']);
Route::get('/reliance-jio-warning-tape', [ProductController::class, 'reliance_jio']);
Route::get('/underground-warning-mesh', [ProductController::class, 'underground_mesh']);
Route::get('/marker-cable-protection-tile', [ProductController::class, 'marker_tile']);
Route::get('/underground-warning-tape', [ProductController::class, 'underground_tape']);
Route::get('/underground-caution-tape', [ProductController::class, 'underground_caution']);
Route::get('/cable-protection-cover-tiles', [ProductController::class, 'cable_tiles']);

// Applications
Route::get('/applications', [ProductController::class, 'applications']);

// Blogs - already handled
Route::get('/blogs', [ProductController::class, 'blogs']);


