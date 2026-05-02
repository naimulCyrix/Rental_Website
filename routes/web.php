<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;

// ---------- PUBLIC ----------
Route::get('/', [PropertyController::class, 'index']);


// ---------- AUTH ----------
Route::get('/register', [UserController::class, 'registerForm']);
Route::post('/register', [UserController::class, 'register']);
Route::get('/login', [UserController::class, 'loginForm']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// ---------- USER ----------
Route::get('/dashboard', [UserController::class, 'dashboard']);

// IMPORTANT: /create must come BEFORE /{id}
Route::get('/properties/create', [PropertyController::class, 'create']);
Route::post('/properties', [PropertyController::class, 'store']);

Route::get('/properties/{id}', [PropertyController::class, 'show']);

Route::post('/bookings', [BookingController::class, 'store']);

// ---------- ADMIN ----------
Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::post('/admin/properties/{id}/approve', [AdminController::class, 'approveProperty']);
Route::post('/admin/properties/{id}/reject', [AdminController::class, 'rejectProperty']);
Route::post('/admin/bookings/{id}/approve', [AdminController::class, 'approveBooking']);
Route::post('/admin/bookings/{id}/reject', [AdminController::class, 'rejectBooking']);
Route::delete('/admin/properties/{id}', [AdminController::class, 'deleteProperty']);
Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser']);