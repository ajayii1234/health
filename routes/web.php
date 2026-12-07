<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UnsubscribeController;
use Illuminate\Support\Facades\Route;

// ---- Public pages ----
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/impact', [PageController::class, 'impact'])->name('impact');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/partners', [PageController::class, 'partners'])->name('partners');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/cookies', [PageController::class, 'cookies'])->name('cookies');

// ---- Contact / enquiry form ----
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// ---- Email unsubscribe ----
Route::get('/unsubscribe/{token}', [UnsubscribeController::class, 'show'])->name('unsubscribe.show');
Route::post('/unsubscribe/{token}', [UnsubscribeController::class, 'confirm'])->name('unsubscribe.confirm');

// ---- Admin area ----
// Admin login (public, at /login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/contacts', [DashboardController::class, 'contacts'])->name('admin.contacts');
        Route::get('/contacts/{id}', [DashboardController::class, 'showContact'])->name('admin.contacts.show');
        Route::post('/contacts/{id}/status', [DashboardController::class, 'updateContactStatus'])->name('admin.contacts.status');
        Route::delete('/contacts/{id}', [DashboardController::class, 'deleteContact'])->name('admin.contacts.delete');
        Route::get('/subscribers', [DashboardController::class, 'subscribers'])->name('admin.subscribers');
        Route::post('/subscribers/{id}/toggle', [DashboardController::class, 'toggleSubscriber'])->name('admin.subscribers.toggle');
        Route::delete('/subscribers/{id}', [DashboardController::class, 'deleteSubscriber'])->name('admin.subscribers.delete');

        Route::get('/newsletter', [NewsletterController::class, 'show'])->name('admin.newsletter');
        Route::post('/newsletter/send', [NewsletterController::class, 'send'])->name('admin.newsletter.send');

        // Content management — edit the content and images of every page.
        Route::get('/pages', [AdminPageController::class, 'index'])->name('admin.pages');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('admin.pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'updatePage'])->name('admin.pages.update');
        Route::post('/pages/{page}/restore', [AdminPageController::class, 'restore'])->name('admin.pages.restore');
        Route::post('/pages/{page}/blocks', [AdminPageController::class, 'storeBlock'])->name('admin.pages.blocks.store');
        Route::put('/pages/{page}/blocks/{block}', [AdminPageController::class, 'updateBlock'])->name('admin.pages.blocks.update');
        Route::delete('/pages/{page}/blocks/{block}', [AdminPageController::class, 'destroyBlock'])->name('admin.pages.blocks.destroy');
        Route::post('/pages/{page}/blocks/{block}/move', [AdminPageController::class, 'moveBlock'])->name('admin.pages.blocks.move');

        // Equipment gallery — photos shown on the public Gallery page.
        Route::get('/gallery', [GalleryController::class, 'index'])->name('admin.gallery');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('admin.gallery.store');
        Route::get('/gallery/{item}/edit', [GalleryController::class, 'edit'])->name('admin.gallery.edit');
        Route::put('/gallery/{item}', [GalleryController::class, 'update'])->name('admin.gallery.update');
        Route::post('/gallery/{item}/toggle', [GalleryController::class, 'toggle'])->name('admin.gallery.toggle');
        Route::post('/gallery/{item}/move', [GalleryController::class, 'move'])->name('admin.gallery.move');
        Route::delete('/gallery/{item}', [GalleryController::class, 'destroy'])->name('admin.gallery.destroy');

        Route::get('/posts', [PostController::class, 'index'])->name('admin.posts');
        Route::get('/posts/create', [PostController::class, 'create'])->name('admin.posts.create');
        Route::post('/posts', [PostController::class, 'store'])->name('admin.posts.store');
        Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/posts/{id}', [PostController::class, 'update'])->name('admin.posts.update');
        Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('admin.posts.destroy');
        Route::post('/posts/{id}/send', [PostController::class, 'sendAsNewsletter'])->name('admin.posts.send');
    });
});
