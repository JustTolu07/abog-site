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

// Quote / enquiry submissions (rate limited; honeypot + validation in the controller)
Route::post('/quote', [App\Http\Controllers\QuoteRequestController::class, 'store'])->middleware('throttle:6,1')->name('quotes.store');

// SEO: dynamic sitemap and robots
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [App\Http\Controllers\SitemapController::class, 'robots'])->name('robots');

// Admin sign-in (guests only). Login attempts are also limited per email + IP inside the controller.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->middleware(['guest', 'throttle:20,1'])->name('login.submit');
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');
});

// Admin area: signed in AND is_admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'throttle:120,1'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::patch('products/{product}/toggle', [App\Http\Controllers\Admin\ProductController::class, 'toggle'])->name('products.toggle');
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class)->except(['show']);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);

    Route::get('quotes/export', [App\Http\Controllers\Admin\QuoteRequestController::class, 'export'])->name('quotes.export');
    Route::resource('quotes', App\Http\Controllers\Admin\QuoteRequestController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('account', [App\Http\Controllers\Admin\AccountController::class, 'edit'])->name('account');
    Route::put('account', [App\Http\Controllers\Admin\AccountController::class, 'update'])->name('account.update');
});
