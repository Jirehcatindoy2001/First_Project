<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    return view('welcome');
});

// About page
Route::get('/about', function () {
    return view('about'); // create resources/views/about.blade.php
});

// Contact page
Route::get('/contact', function () {
    return view('contact'); // create resources/views/contact.blade.php
});

// Dashboard (only visible if logged in)
Route::get('/dashboard', function () {
    if (!session('user_id')) {
        return redirect('/login');
    }
    return view('dashboard'); // create resources/views/dashboard.blade.php
});

// Login page
Route::get('/login', function () {
    return view('auth.login'); // create resources/views/auth/login.blade.php
});

// Handle login form
Route::post('/login', function (Request $request) {
    // Example only: in real projects, validate against DB
    if ($request->username === 'admin' && $request->password === '1234') {
        session(['user_id' => 1]); // store fake user_id
        return redirect('/dashboard');
    }
    return back()->withErrors(['Invalid credentials']);
});

// Register page
Route::get('/register', function () {
    return view('auth.register'); // create resources/views/auth/register.blade.php
});

// Handle registration (dummy example)
Route::post('/register', function (Request $request) {
    // Here you would normally save to database
    // For now, auto-login after "registration"
    session(['user_id' => 2]);
    return redirect('/dashboard');
});

// Logout
Route::get('/logout', function () {
    session()->forget('user_id'); // remove session
    return redirect('/');
});
