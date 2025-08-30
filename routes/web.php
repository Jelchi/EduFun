<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\WriterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'index']);

Route::get('/courses', [CourseController::class, 'show']);

Route::get('/writers', [WriterController::class, 'index']);

Route::get('/category', [CategoryController::class, 'index']);

Route::get('/about', [CourseController::class, 'about_us']);
