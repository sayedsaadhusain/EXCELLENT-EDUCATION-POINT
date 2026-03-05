<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\AttendanceController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/batches', [BatchController::class, 'index']);
Route::get('/batches/create', [BatchController::class, 'create']);
Route::post('/batches', [BatchController::class, 'store']);
Route::get('/batches/{batch}/edit', [BatchController::class, 'edit']);
Route::put('/batches/{batch}', [BatchController::class, 'update']);
Route::delete('/batches/{batch}', [BatchController::class, 'destroy']);

Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/create', [StudentController::class, 'create']);
Route::post('/students', [StudentController::class, 'store']);
Route::get('/students/{student}/edit', [StudentController::class, 'edit']);
Route::put('/students/{student}', [StudentController::class, 'update']);
Route::delete('/students/{student}', [StudentController::class, 'destroy']);

Route::get('/fees', [FeeController::class, 'index']);
Route::get('/fees/create', [FeeController::class, 'create']);
Route::post('/fees', [FeeController::class, 'store']);
Route::get('/fees/{fee}/edit', [FeeController::class, 'edit']);
Route::put('/fees/{fee}', [FeeController::class, 'update']);
Route::delete('/fees/{fee}', [FeeController::class, 'destroy']);

Route::get('/attendance', [AttendanceController::class, 'index']);
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance');
