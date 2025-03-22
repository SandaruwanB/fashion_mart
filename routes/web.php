<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');
Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');
Route::get('/contact', function () {
    return Inertia::render('Contacts');
})->name('contact');
Route::get('/products', function () {
    return Inertia::render('Products');
})->name('products');
Route::get('/services', function () {
    return Inertia::render('Services');
})->name('services');

Route::get('dashboard', function () {
    return Inertia::render('admin/Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('users', function () {
    return Inertia::render('admin/Users');
})->middleware(['auth', 'verified'])->name('userManager');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
