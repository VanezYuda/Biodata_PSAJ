<?php

use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('login');
});

Route::get('/biodata', function () {
    return view('biodata');
});

Route::get('/dashboard', function () {
    return view('layouts.app');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('/login', [LoginController::class, 'showLogin']);
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [LoginController::class, 'showRegister']);
Route::post('/register', [LoginController::class, 'register']);

Route::resource('/kelas', KelasController::class);
Route::resource('/jurusans', JurusanController::class);
Route::resource('/siswas', SiswaController::class);
