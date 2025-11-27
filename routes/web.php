<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register/user', [RegisterController::class, 'showUserForm'])->name('user.register');
Route::post('/register/user', [RegisterController::class, 'userRegister'])->name('user.register');

Route::get('/register/admin', [RegisterController::class, 'showAdminForm'])->name('admin.register');
Route::post('/register/admin', [RegisterController::class, 'adminRegister'])->name('admin.register');

Route::get('/verify', [RegisterController::class, 'showVerifyForm'])->name('verify.form');
Route::post('/verify', [RegisterController::class, 'verifyCode'])->name('verify.code');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/dashboard', function () {
    return view('dashboard');
})->name('admin.dashboard');
