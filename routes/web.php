<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerRegistrationController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\AdminLoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/customer/register', [CustomerRegistrationController::class, 'showRegistrationForm'])->name('customer.register');
Route::post('/customer/register', [CustomerRegistrationController::class, 'register']);

Route::get('/admin/register', [AdminRegistrationController::class, 'showRegistrationForm'])->name('admin.register');
Route::post('/admin/register', [AdminRegistrationController::class, 'register']);

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);


Route::get('/admin/dashboard',[AdminLoginController::class,'dashbord'])->name('admin.dashbord');

Route::get('/web/welcome',[AdminLoginController::class,'welcome'])->name('admin.welcome');

Route::get('/logout', [AdminLoginController::class, 'logout'])->name('logout');

