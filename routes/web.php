<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\HocController;
use App\Http\Controllers\Client\SinhVienController;
use App\Http\Controllers\Client\KhachSanController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/hoc', [HocController::class, 'index']);
Route::get('/sinhvien', [SinhVienController::class, 'index']);
Route::get('/khachsan', [KhachSanController::class, 'index']);
