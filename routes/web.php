<?php


use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Auth::routes(); // Includes login, register, reset, etc.

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

Route::get('/login',function(){
    return view('auth.login');
});
Route::get('/register',function(){
    return view('auth.register');
});



Route::get('/logout', function () {
    session()->forget('token');
    return redirect('/login');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
