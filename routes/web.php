<?php

use App\Http\Controllers\AdminDashboard\AdminUserController;
use App\Http\Controllers\AdminDashboard\AuthadminController;
use App\Http\Controllers\AdminDashboard\DashboardController;
use App\Http\Controllers\AdminDashboard\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//admin auth
Route::get('/admin/login', [AuthadminController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthadminController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AuthadminController::class, 'logout'])->name('admin.logout');

//dashboard
Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])
->name('admin.dashboard');


//posts routes
Route::resource('/posts',PostController::class)->middleware('auth');

//users routes
Route::resource('/users',AdminUserController::class)->middleware('auth');
