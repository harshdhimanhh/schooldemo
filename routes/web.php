<?php

use App\Http\Controllers\FrontendController;

Route::controller(FrontendController::class)->group(function () {
    Route::get('/', 'home')->name('frontend.home');
    Route::get('/about-us', 'about')->name('frontend.about');
    Route::get('/infrastructure', 'infrastructure')->name('frontend.infrastructure');
    Route::get('/facilities', 'facilities')->name('frontend.facilities');
    Route::get('/admissions', 'admissions')->name('frontend.admissions');
    Route::get('/gallery', 'gallery')->name('frontend.gallery');
    Route::get('/events', 'events')->name('frontend.events');
    Route::get('/news-blogs', 'blogs')->name('frontend.blogs');
    Route::get('/faculty-staff', 'faculty')->name('frontend.faculty');
    Route::get('/careers', 'careers')->name('frontend.careers');
    Route::get('/faq', 'faq')->name('frontend.faq');
    Route::get('/contact-us', 'contact')->name('frontend.contact');
});

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/home', function() {
    return redirect('/admin/dashboard');
})->name('home');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
});
