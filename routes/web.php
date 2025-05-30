<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\ProductCategController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardSlideController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\SellerRequestController;


Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', function () {
        return Inertia::render('About');
    })->name('about');
    Route::get('/contact', [ContactsController::class, 'create'])->name('contact');
    Route::post('/contact', [ContactsController::class, 'store'])->name('storecontact');
    Route::get('/products', [ProductController::class, 'indexUser'])->name('products');
    Route::get('/services', function () {
        return Inertia::render('Services');
    })->name('services');
});

Route::middleware(['auth', 'role:seller'])->group(function (){
    Route::get('sell/dashboard', [DashboardController::class, 'indexSeller'])->name('seller.dashboard');
    Route::get('sell/products', [ProductController::class, 'indexSeller'])->name('seller.products');
    Route::get('sell/orders', [SalesController::class, 'indexSeller'])->name('seller.orders');

    Route::get('sell/products/add', [ProductController::class, 'create'])->name('seller.products.create');
    Route::post('sell/products/add', [ProductController::class, 'store'])->name('seller.products.store');
    Route::get('sell/products/view/{id}', [ProductController::class, 'show'])->name('seller.products.view');
    Route::put('sell/products/view/{id}', [ProductController::class, 'update'])->name('seller.products.update');
    Route::delete('sell/product/delete/{id}', [ProductController::class, 'destroy'])->name('seller.products.remove');
});

Route::middleware(['auth', 'role:buyer'])->group(function (){
    Route::delete('buyer/cart/remove/{id}', [SalesController::class, 'removeCartItem'])->name('buyer.cart.remove');
    Route::get('cart/view', [SalesController::class, 'getCart'])->name('buyer.cart.view');
    Route::post('cart/add', [SalesController::class, 'store'])->name('buyer.item.create');
    Route::put('cart/value/{id}', [SalesController::class, 'updateQty'])->name('buyer.cart.qty');
    Route::put('cart/validate', [SalesController::class, 'validateOrders'])->name('cart.validate');

    Route::get('purchase/history', [SalesController::class, 'getHistory'])->name('purchse.history');

    Route::post('seller/request', [SellerRequestController::class, 'store'])->name('seller.request.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('admin/users', [UserController::class, 'index'])->name('userManager');
    Route::delete('admin/users/{id}', [UserController::class, 'destroy']);
    Route::get('admin/users/view/{id}', [UserController::class, 'show'])->name('users.view');
    Route::put('admin/users/view/{id}', [UserController::class, 'update'])->name('users.update');
    Route::get('admin/users/add', [UserController::class, 'create']);
    Route::post('admin/users/add', [UserController::class, 'store'])->name('users.store');

    Route::get('admin/product/category', [ProductCategController::class, 'index']);
    Route::get('admin/product/category/add', [ProductCategController::class, 'create'])->name('categ.create');
    Route::post('admin/product/category/add', [ProductCategController::class, 'store'])->name('categ.store');
    Route::delete('admin/product/category/{id}', [ProductCategController::class, 'destroy']);
    Route::get('admin/product/category/view/{id}', [ProductCategController::class, 'show'])->name('categ.edit');
    Route::put('admin/product/category/view/{id}', [ProductCategController::class, 'update'])->name('categ.update');

    Route::get('admin/products', [ProductController::class, 'index']);


    Route::get('admin/contacts', [ContactsController::class, 'index']);
    Route::delete('admin/contacts/{id}', [ContactsController::class, 'destroy']);
    Route::put('admin/contacts/{id}', [ContactsController::class, 'update']);

    Route::get('admin/sales', [SalesController::class, 'index'])->name('admin.sales');

    Route::get('admin/requests', [SellerRequestController::class, 'index'])->name('admin.requests');
    Route::put('admin/requests/approve/{id}', [SellerRequestController::class, 'approve'])->name('admin.request.approve');
    Route::delete('admin/requests/{id}', [SellerRequestController::class, 'destroy'])->name('admin.request.remove');

    Route::get('admin/slider', [DashboardSlideController::class, 'index']);
    Route::get('admin/slider/add', [DashboardSlideController::class, 'create']);
    Route::post('admin/slider/add', [DashboardSlideController::class, 'store'])->name('slider.store');
    Route::get('admin/slider/view/{id}', [DashboardSlideController::class, 'show'])->name('slider.view');
    Route::put('admin/slider/view/{id}', [DashboardSlideController::class, 'update'])->name('slider.update');
    Route::delete('admin/slider/{id}', [DashboardSlideController::class, 'destroy'])->name('slider.delete');

    Route::get('admin/testimonials', [TestimonialsController::class, 'index'])->name('admin.testimonials');
    Route::delete('admin/testimonials/{id}', [TestimonialsController::class, 'destroy'])->name('testimonial.delete');
    Route::put('admin/testimonials/active/{id}', [TestimonialsController::class, 'enable'])->name('testimonial.enable');
    Route::put('admin/testimonials/deactive/{id}', [TestimonialsController::class, 'disable'])->name('testimonial.disable');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
