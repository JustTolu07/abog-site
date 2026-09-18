<?php

use Illuminate\Support\Facades\Route;

// Standard static page routes mapping directly to Blade views
Route::get('/about', function () { return view('pages.about'); })->name('about');

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/process', function () { return view('pages.process'); })->name('process');
Route::get('/projects', function () { return view('pages.projects'); })->name('projects');

// Dynamic routes using controllers for data-driven pages
// The 'collections' route displays all categories
Route::get('/collections', [App\Http\Controllers\CollectionController::class, 'index'])->name('collections');
// The 'category' route expects a category slug and shows its products
Route::get('/collections/{category}', [App\Http\Controllers\CollectionController::class, 'showCategory'])->name('collections.category');
// The 'product' route expects both category and product slugs to show a specific product
Route::get('/collections/{category}/{product}', [App\Http\Controllers\ProductController::class, 'show'])->name('collections.product');

// Admin Login Routes (outside auth middleware)
Route::prefix('admin')->name('admin.')->group(function () {
    // throttle:5,1 limits to 5 attempts per minute
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->middleware(['guest', 'throttle:5,1']);
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');
});

// Admin Management Routes (protected by auth and admin middleware)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    // Resource route automatically creates standard CRUD routes (index, create, store, show, edit, update, destroy)
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::resource('quotes', App\Http\Controllers\Admin\QuoteRequestController::class)->only(['index', 'destroy']);
});
