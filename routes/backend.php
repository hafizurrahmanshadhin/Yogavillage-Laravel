<?php

use App\Http\Controllers\Backend\AdController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\FaQController;
use App\Http\Controllers\Backend\Settings\DynamicPageController;
use App\Http\Controllers\Backend\Settings\FacebookSettingController;
use App\Http\Controllers\Backend\Settings\GoogleSettingController;
use App\Http\Controllers\Backend\Settings\MailSettingController;
use App\Http\Controllers\Backend\Settings\ProfileController;
use App\Http\Controllers\Backend\Settings\SocialMediaController;
use App\Http\Controllers\Backend\Settings\StripeSettingController;
use App\Http\Controllers\Backend\Settings\SystemSettingController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


// Route::controller(BannerController::class)->group(function () {
//     Route::get('/banner', 'index')->name('admin.banner.index');
//     Route::get('/banner/create', 'create')->name('admin.banner.create');
//     Route::post('/banner/store', 'store')->name('admin.banner.store');
//     Route::get('/banner/edit/{id}', 'edit')->name('admin.banner.edit');
//     Route::post('/banner/update/{id}', 'update')->name('admin.banner.update');
//     Route::post('/banner/status/{id}', 'status')->name('admin.banner.status');
//     Route::post('/banner/destroy/{id}', 'destroy')->name('admin.banner.destroy');
// });

//! Route for Ad
Route::controller(AdController::class)->group(function () {
    Route::get('/ad', 'index')->name('admin.ad.index');
    Route::get('/ad/create', 'create')->name('admin.ad.create');
    Route::post('/ad/store', 'store')->name('admin.ad.store');
    Route::get('/ad/edit/{id}', 'edit')->name('admin.ad.edit');
    Route::post('/ad/update/{id}', 'update')->name('admin.ad.update');
    Route::post('/ad/status/{id}', 'status')->name('admin.ad.status');
    Route::post('/ad/destroy/{id}', 'destroy')->name('admin.ad.destroy');
    Route::get('/ad/single/{id}', 'single')->name('admin.ad.single');
});

//! Route for Category
Route::controller(CategoryController::class)->group(function () {
    Route::get('/category', 'index')->name('admin.category.index');
    Route::get('/category/create', 'create')->name('admin.category.create');
    Route::post('/category/store', 'store')->name('admin.category.store');
    Route::get('/category/edit/{id}', 'edit')->name('admin.category.edit');
    Route::post('/category/update/{id}', 'update')->name('admin.category.update');
    Route::post('/category/status/{id}', 'status')->name('admin.category.status');
    Route::post('/category/destroy/{id}', 'destroy')->name('admin.category.destroy');
});

//! Route for Faq
Route::controller(FaQController::class)->group(function () {
    Route::get('/faq', 'index')->name('faq.index');
    Route::get('/faq/create', 'create')->name('faq.create');
    Route::post('/faq/store', 'store')->name('faq.store');
    Route::get('/faq/edit/{id}', 'edit')->name('faq.edit');
    Route::post('/faq/update/{id}', 'update')->name('faq.update');
    Route::post('/faq/status/{id}', 'status')->name('faq.status');
    Route::post('/faq/destroy/{id}', 'destroy')->name('faq.destroy');
});


//! Route for ProfileController
Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile.setting');
Route::post('/update-profile', [ProfileController::class, 'UpdateProfile'])->name('update.profile');

//! This route is for updating the user's profile
Route::post('/update-profile-picture', [ProfileController::class, 'UpdateProfilePicture'])->name('update.profile.picture');
Route::post('/update-profile-password', [ProfileController::class, 'UpdatePassword'])->name('update.Password');


//! Route for SystemSettingController
Route::get('/system-setting', [SystemSettingController::class, 'index'])->name('system.index');
Route::post('/system-setting', [SystemSettingController::class, 'update'])->name('system.update');

//! Route for MailSettingController
Route::get('/mail-setting', [MailSettingController::class, 'index'])->name('mail.setting');
Route::post('/mail-setting', [MailSettingController::class, 'update'])->name('mail.update');

//! Route for SocialMediaController
Route::get('/social-media', [SocialMediaController::class, 'index'])->name('social.index');
Route::post('/social-media', [SocialMediaController::class, 'update'])->name('social.update');
Route::delete('/social-media/{id}', [SocialMediaController::class, 'destroy'])->name('social.delete');

//! Route for DynamicpageController
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic-page', 'index')->name('dynamic_page.index');
    Route::get('/dynamic-page/create', 'create')->name('dynamic_page.create');
    Route::post('/dynamic-page/store', 'store')->name('dynamic_page.store');
    Route::get('/dynamic-page/edit/{id}', 'edit')->name('dynamic_page.edit');
    Route::post('/dynamic-page/update/{id}', 'update')->name('dynamic_page.update');
    Route::get('/dynamic-page/status/{id}', 'status')->name('dynamic_page.status');
    Route::delete('/dynamic-page/destroy/{id}', 'destroy')->name('dynamic_page.destroy');
});

//! Route for StripeSettingController
Route::get('/stripe-setting', [StripeSettingController::class, 'index'])->name('stripe.index');
Route::post('/stripe-setting', [StripeSettingController::class, 'update'])->name('stripe.update');

//! Route for Google Login
Route::get('/google-setting', [GoogleSettingController::class, 'index'])->name('google.index');
Route::post('/google-setting', [GoogleSettingController::class, 'update'])->name('google.update');

//! Route for Facebook Login
Route::get('/facebook-setting', [FacebookSettingController::class, 'index'])->name('facebook.index');
Route::post('/facebook-setting', [FacebookSettingController::class, 'update'])->name('facebook.update');
