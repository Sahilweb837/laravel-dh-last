<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryAdminController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\Admin\RoomAdminController;
use App\Http\Controllers\Admin\SeoAdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Resort Routes (SEO-Clean URLs)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/rooms', [PageController::class, 'rooms'])->name('rooms');
Route::get('/rooms/{slug}', [PageController::class, 'roomDetail'])->name('rooms.show');
Route::get('/destination-wedding', [PageController::class, 'destinationWedding'])->name('destination-wedding');
Route::get('/events', [PageController::class, 'events'])->name('events');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');

// Forms
Route::post('/inquiry', [PageController::class, 'submitInquiry'])->middleware('throttle:10,1')->name('inquiry.submit');
Route::post('/newsletter', [PageController::class, 'subscribeNewsletter'])->middleware('throttle:10,1')->name('newsletter.subscribe');

// Dynamic Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{category}', [BlogController::class, 'index'])->name('blog.category');
Route::get('/blog/{category}/{slug}', [BlogController::class, 'show'])->name('blog.detail.category');
Route::get('/blog/{slug}', [BlogController::class, 'showBySlug'])->name('blog.detail');

// Dynamic SEO Files
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');

// Legacy URL 301 Redirects (preserve Google SEO equity from old Resort-Dhauladhar site)
Route::redirect('/index.php', '/', 301);
Route::redirect('/about.php', '/about', 301);
Route::redirect('/rooms.php', '/rooms', 301);
Route::redirect('/rooms.html', '/rooms', 301);
Route::redirect('/destination-wedding.php', '/destination-wedding', 301);
Route::redirect('/events.php', '/events', 301);
Route::redirect('/events.html', '/events', 301);
Route::redirect('/gallery.html', '/gallery', 301);
Route::redirect('/contact.html', '/contact', 301);
Route::redirect('/privacypolicy.html', '/privacy-policy', 301);
Route::redirect('/blog.php', '/blog', 301);
Route::get('/room-details.html', function () {
    $room = request()->query('room', 'executive-room');
    return redirect()->route('rooms.show', $room, 301);
});

/*
|--------------------------------------------------------------------------
| Admin Panel v2 Routes (Protected & Secure)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Dynamic Blogs + Visual Section Builder
        Route::get('/blogs', [BlogAdminController::class, 'index'])->name('blogs.index');
        Route::get('/blogs/create', [BlogAdminController::class, 'create'])->name('blogs.create');
        Route::get('/blogs/builder', [BlogAdminController::class, 'builder'])->name('blogs.builder');
        Route::get('/blogs/{blog}/builder', [BlogAdminController::class, 'builder'])->name('blogs.builder.edit');
        Route::post('/blogs', [BlogAdminController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/{blog}/edit', [BlogAdminController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [BlogAdminController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{blog}', [BlogAdminController::class, 'destroy'])->name('blogs.destroy');
        Route::post('/blogs/upload-image', [BlogAdminController::class, 'uploadSectionImage'])->name('blogs.upload-image');

        // Google Reviews Management
        Route::resource('reviews', ReviewAdminController::class)->except(['show']);

        // Rooms Management
        Route::resource('rooms', RoomAdminController::class)->except(['show']);

        // Inquiries & Newsletter Management
        Route::get('/inquiries', [InquiryAdminController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}', [InquiryAdminController::class, 'updateStatus'])->name('inquiries.update');
        Route::delete('/inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('inquiries.destroy');
        Route::get('/subscribers', [InquiryAdminController::class, 'subscribers'])->name('subscribers.index');

        // SEO Settings
        Route::get('/seo', [SeoAdminController::class, 'index'])->name('seo.index');
        Route::post('/seo', [SeoAdminController::class, 'update'])->name('seo.update');
    });
});
