<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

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
});

Route::get('indexpage', function () {
    return view('index');
});

Route::get('/home',[UserController::class,'index']);
Route::get('/program',[UserController::class,'programs']);
// ................................................................
// Show Contact Page (GET request)
Route::get('/contact', function () {
    return view('contact');  // contact.blade.php
});

// Handle Form Submission (POST request)
Route::post('/contact-submit', [UserController::class, 'contactadd']);
// .................................................................
Route::get('/about',[UserController::class,'aboutus']);


Route::get('/App', [UserController::class, 'showApplyForm']); // Show the form
Route::post('/apply-submit', [UserController::class, 'applySubmit'])->name('apply.submit'); // Handle form submission



Route::get('/Learn',[UserController::class,'LearnMore']);
// ..............................................................
// Sign In Page
Route::get('/login', function () {
    return view('auth.login');
});

Route::post('/sign', [UserController::class, 'signin']);

Route::get('/dashboard', function () {
    return view('dashboard');
});

// ...............................................................

// Logout
Route::post('/logout', [UserController::class, 'logout'])->name('logout');


Route::get('/register', function () {
    return view('auth.register');  // resources/views/auth/register.blade.php
});

Route::post('/register', [UserController::class, 'register']);
