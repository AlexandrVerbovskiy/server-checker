<?php

use App\Http\Controllers\Controller;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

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

Route::middleware('guest')->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/login', 'Controller@adminLogin')->name('login');
});

Route::get('/', '\App\Http\Controllers\Controller@index');

Route::middleware([IsAuth::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/logout', 'Controller@logout')->name('logout');
});

Route::middleware([IsAdmin::class])->namespace('\App\Http\Controllers')->group(function () {
    Route::post('/admin/create-server-link', 'Controller@createServerLink')->name('admin.create-server-link');
    Route::post('/admin/delete-server-link', 'Controller@deleteServerLink')->name('admin.delete-server-link');
});
