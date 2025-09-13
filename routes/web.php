<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Welcome;
use App\Http\Controllers\Login;
use App\Http\Controllers\Signup;
use App\Http\Controllers\Validatelogin;
use App\Http\Controllers\Forgot;
use App\Http\Controllers\Recover;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Maindashboard;


Route::get('/', [Welcome::class, 'index']);

Route::get('/signup', [Signup::class, 'index'])->name('signup');
Route::post('/signup', [Signup::class, 'signuppost'])->name('signuppost');

Route::get('/login', [Login::class, 'index'])->name('login.form');      
Route::post('/login', [Login::class, 'loginpost'])->name('loginpost');  

Route::get('/forgot', [Forgot::class, 'index'])->name('forgot');
Route::get('/recover', [Recover::class, 'index'])->name('recover');

Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');
Route::get('/maindashboard', [Maindashboard::class, 'index'])->name('maindashboard');

Route::get('/validatelogin', [Validatelogin::class, 'index'])->name('validatelogin');
