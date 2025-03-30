<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ContactsController;
use App\Http\Middleware\RedirectIfAuthenticated;


Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/', function () {
        return Inertia::render('Home');
    })->name('home');
    Route::get('/about', function () {
        return Inertia::render('About');
    })->name('about');
    Route::get('/contact', [ContactsController::class, 'create'])->name('contact');
    Route::post('/contact', [ContactsController::class, 'store'])->name('storecontact');
    Route::get('/products', function () {
        return Inertia::render('Products');
    })->name('products');
    Route::get('/services', function () {
        return Inertia::render('Services');
    })->name('services');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', function () {
        return Inertia::render('admin/Dashboard');
    })->name('dashboard');
    Route::get('admin/users', function () {
        return Inertia::render('admin/Users');
    })->name('userManager');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
