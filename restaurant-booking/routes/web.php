<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ReservationController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');

// New dedicated reservation routes
Route::get('/reserve', [ReservationController::class, 'show'])->name('reserve.show');
Route::post('/reserve', [ReservationController::class, 'store'])->name('reserve.store')->middleware('throttle:3,1');
Route::get('/reserve/availability', [ReservationController::class, 'checkAvailability'])->name('reserve.availability');
Route::get('/reserve/confirmed/{reference}', [ReservationController::class, 'confirmed'])->name('reserve.confirmed');

Route::get('/news/{news}', [\App\Http\Controllers\Frontend\NewsController::class, 'show'])->name('news.show');


Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'am'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Admin Routes (Protected)
use App\Http\Controllers\Admin\BookingController as AdminBooking;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\RoomTableController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ContentBlockController;
use App\Http\Controllers\Admin\TimeSlotController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('/users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');

    Route::resource('bookings', AdminBooking::class);
    Route::post('/bookings/{booking}/approve', [AdminBooking::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [AdminBooking::class, 'reject'])->name('bookings.reject');

    Route::post('/menu/update-order', [MenuController::class, 'updateOrder'])->name('menu.updateOrder');
    Route::resource('menu', MenuController::class);
    Route::resource('rooms-tables', RoomTableController::class);
    Route::resource('areas', \App\Http\Controllers\Admin\AreaController::class);
    Route::post('/areas/{area}/toggle', [\App\Http\Controllers\Admin\AreaController::class, 'toggle'])->name('areas.toggle');
    Route::resource('time-slots', TimeSlotController::class);

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Hero Slides
    Route::post('/hero-slides', [\App\Http\Controllers\Admin\HeroSlideController::class, 'store'])->name('hero-slides.store');
    Route::post('/hero-slides/update-order', [\App\Http\Controllers\Admin\HeroSlideController::class, 'updateOrder'])->name('hero-slides.updateOrder');
    Route::post('/hero-slides/{hero_slide}/toggle', [\App\Http\Controllers\Admin\HeroSlideController::class, 'toggle'])->name('hero-slides.toggle');
    Route::delete('/hero-slides/{hero_slide}', [\App\Http\Controllers\Admin\HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

    // Our Story Slides
    Route::post('/story-slides', [\App\Http\Controllers\Admin\OurStorySlideController::class, 'store'])->name('story-slides.store');
    Route::post('/story-slides/update-order', [\App\Http\Controllers\Admin\OurStorySlideController::class, 'updateOrder'])->name('story-slides.updateOrder');
    Route::post('/story-slides/{story_slide}/toggle', [\App\Http\Controllers\Admin\OurStorySlideController::class, 'toggle'])->name('story-slides.toggle');
    Route::delete('/story-slides/{story_slide}', [\App\Http\Controllers\Admin\OurStorySlideController::class, 'destroy'])->name('story-slides.destroy');

    Route::resource('email-templates', \App\Http\Controllers\Admin\EmailTemplateController::class)->only(['index', 'edit', 'update']);

    Route::get('/landing-sections', [\App\Http\Controllers\Admin\LandingSectionController::class, 'index'])->name('landing-sections.index');
    Route::post('/landing-sections/update', [\App\Http\Controllers\Admin\LandingSectionController::class, 'updateConfig'])->name('landing-sections.update');

    Route::post('/news/update-order', [\App\Http\Controllers\Admin\NewsItemController::class, 'updateOrder'])->name('news.updateOrder');
    Route::resource('news', \App\Http\Controllers\Admin\NewsItemController::class);

    Route::post('/testimonials/update-order', [\App\Http\Controllers\Admin\TestimonialController::class, 'updateOrder'])->name('testimonials.updateOrder');
    Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);

    Route::resource('content-blocks', ContentBlockController::class);

    Route::get('/notifications/check', [\App\Http\Controllers\Admin\NotificationController::class, 'check'])->name('notifications.check');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
