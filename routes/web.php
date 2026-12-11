<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\Member;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::middleware('track')->group(function () {
    Route::get('/', [Site\HomeController::class, 'index'])->name('home');
    Route::get('/about', [Site\HomeController::class, 'about'])->name('about');
    Route::get('/publications', [Site\PublicationController::class, 'index'])->name('publications.index');
    Route::get('/opini', [Site\MediaArticleController::class, 'index'])->name('opinions.index');
    Route::get('/books', [Site\BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [Site\BookController::class, 'show'])->name('books.show');
    Route::get('/blog', [Site\BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{post}', [Site\BlogController::class, 'show'])->name('blog.show');
    Route::get('/contact', [Site\ContactController::class, 'create'])->name('contact');
    Route::get('/privacy', [Site\HomeController::class, 'privacy'])->name('privacy');
});
Route::post('/contact', [Site\ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/books/{book}/preview', [Site\BookController::class, 'preview'])->middleware('throttle:reader')->name('books.preview');
Route::get('/sitemap.xml', [Site\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [Site\SeoController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [Auth\RegisterController::class, 'create'])->name('register');
    Route::post('/register', [Auth\RegisterController::class, 'store'])->middleware('throttle:register');
    Route::get('/login', [Auth\LoginController::class, 'create'])->name('login');
    Route::post('/login', [Auth\LoginController::class, 'store'])->middleware('throttle:login');
    Route::get('/forgot-password', [Auth\PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [Auth\PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [Auth\PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [Auth\PasswordResetController::class, 'update'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [Auth\LoginController::class, 'destroy'])->name('logout');
    Route::get('/email/verify', [Auth\VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [Auth\VerificationController::class, 'verify'])->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [Auth\VerificationController::class, 'send'])->middleware('throttle:3,1')->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Area anggota
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/', [Member\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [Member\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [Member\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [Member\ProfileController::class, 'password'])->name('password.update');
    Route::delete('/avatar', [Member\ProfileController::class, 'removeAvatar'])->name('avatar.destroy');
    Route::get('/favorites', [Member\LibraryController::class, 'favorites'])->name('favorites');
    Route::get('/history', [Member\LibraryController::class, 'history'])->name('history');
    Route::get('/downloads', [Member\LibraryController::class, 'downloads'])->name('downloads');
    Route::post('/favorites/{book}', [Member\LibraryController::class, 'toggleFavorite'])->name('favorites.toggle');
});

// Pembaca e-book: wajib login + verifikasi email (bila diaktifkan) + pemeriksaan hak akses di controller.
Route::middleware(['auth', 'throttle:reader'])->group(function () {
    Route::get('/read/{book}', [Member\ReaderController::class, 'show'])->name('reader.show');
    Route::get('/read/{book}/stream', [Member\ReaderController::class, 'stream'])->name('reader.stream');
    Route::post('/read/{book}/progress', [Member\ReaderController::class, 'progress'])->name('reader.progress');
    Route::get('/read/{book}/download', [Member\ReaderController::class, 'download'])->name('reader.download');
});

/*
|--------------------------------------------------------------------------
| Dashboard Super Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');

    Route::middleware('permission:settings.manage')->group(function () {
        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::delete('/settings/image/{key}', [Admin\SettingController::class, 'removeImage'])->name('settings.image.destroy');
    });

    Route::middleware('permission:profile.manage')->group(function () {
        Route::get('/profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/{section}', [Admin\ProfileItemController::class, 'store'])->name('profile.items.store');
        Route::put('/profile/{section}/{id}', [Admin\ProfileItemController::class, 'update'])->name('profile.items.update');
        Route::delete('/profile/{section}/{id}', [Admin\ProfileItemController::class, 'destroy'])->name('profile.items.destroy');
    });

    Route::middleware('permission:books.manage')->group(function () {
        Route::resource('books', Admin\BookController::class)->except('show');
        Route::post('/books/{book}/preview/regenerate', [Admin\BookController::class, 'regeneratePreview'])->name('books.preview.regenerate');
        Route::get('/books/{book}/file', [Admin\BookController::class, 'file'])->name('books.file');
        Route::post('/books/{book}/preview/images', [Admin\BookController::class, 'storePreviewImages'])->name('books.preview.images');
        Route::resource('book-categories', Admin\BookCategoryController::class)->except(['show', 'create', 'edit']);
    });

    Route::middleware('permission:blog.manage')->group(function () {
        Route::resource('posts', Admin\BlogPostController::class)->except('show');
        Route::post('/posts/upload-image', [Admin\BlogPostController::class, 'uploadImage'])->name('posts.upload-image');
        Route::resource('blog-categories', Admin\BlogCategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('blog-tags', Admin\BlogTagController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    Route::middleware('permission:publications.manage')->group(function () {
        Route::resource('publications', Admin\PublicationController::class)->except('show');
        Route::resource('media-articles', Admin\MediaArticleController::class)->except('show');
        Route::resource('research', Admin\ResearchProjectController::class)->except('show')->parameters(['research' => 'research']);
    });

    Route::middleware('permission:members.manage')->group(function () {
        Route::get('/members', [Admin\MemberController::class, 'index'])->name('members.index');
        Route::get('/members/{member}', [Admin\MemberController::class, 'show'])->name('members.show');
        Route::get('/members/{member}/edit', [Admin\MemberController::class, 'edit'])->name('members.edit');
        Route::put('/members/{member}', [Admin\MemberController::class, 'update'])->name('members.update');
        Route::patch('/members/{member}/status', [Admin\MemberController::class, 'toggleStatus'])->name('members.status');
        Route::delete('/members/{member}', [Admin\MemberController::class, 'destroy'])->name('members.destroy');
    });

    Route::middleware('permission:messages.manage')->group(function () {
        Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
    });

    Route::get('/audit-logs', [Admin\AuditLogController::class, 'index'])->middleware('permission:audit.view')->name('audit.index');

    Route::middleware('permission:backup.manage')->group(function () {
        Route::get('/backups', [Admin\BackupController::class, 'index'])->name('backups.index');
        Route::post('/backups', [Admin\BackupController::class, 'store'])->name('backups.store');
        Route::get('/backups/{backup}/download', [Admin\BackupController::class, 'download'])->name('backups.download');
        Route::post('/backups/{backup}/restore', [Admin\BackupController::class, 'restore'])->name('backups.restore');
        Route::post('/backups/upload-restore', [Admin\BackupController::class, 'uploadRestore'])->name('backups.upload-restore');
        Route::delete('/backups/{backup}', [Admin\BackupController::class, 'destroy'])->name('backups.destroy');
        Route::get('/security', [Admin\SecurityController::class, 'index'])->name('security.index');
        Route::post('/security/clear-cache', [Admin\SecurityController::class, 'clearCache'])->name('security.clear-cache');
    });
});
