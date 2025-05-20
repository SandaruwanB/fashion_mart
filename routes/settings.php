<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('settings/password', [PasswordController::class, 'update'])->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('appearance');


    Route::get('user/settings/password', function(){
        return Inertia::render('settings/UserPassword');
    })->name('user.settings');
    Route::get('user/settings/profile', function(){
        return Inertia::render('settings/UserProfile');
    })->name('user.profile');
    Route::patch('user/settings/profile', [ProfileController::class, 'updateUser'])->name('user.profile.update');
    Route::put('user/settings/password', [PasswordController::class, 'update'])->name('user.password.update');

    Route::get('sell/settings/password', function(){
        return Inertia::render('settings/SellerPassword');
    })->name('seller.settings');
    Route::get('sell/settings/profile', function(){
        return Inertia::render('settings/SellerProfile');
    })->name('seller.profile');
    Route::patch('sell/settings/profile', [ProfileController::class, 'updateSeller'])->name('seller.profile.update');
    Route::put('sell/settings/password', [PasswordController::class, 'update'])->name('seller.password.update');
});
