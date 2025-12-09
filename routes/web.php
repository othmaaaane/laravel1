<?php

use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
});

Route::get('/register', function () {
    return view('Register');
});

Route::post('/register', [MemberController::class,'store'])->name('store_member');
Route::post('/login', [MemberController::class,'verify'])->name('verify_member');

Route::get('/dashboard', function () {
    return view('dashboard');
});
