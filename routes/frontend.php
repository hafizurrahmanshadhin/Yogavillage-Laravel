<?php

use App\Http\Controllers\Backend\FaQController;
use App\Http\Controllers\Backend\Settings\DynamicPageController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;


Route::get('/page/faq', [PageController::class, 'faq'])->name('dynamicPage.faq');
Route::get('/page/privacy-and-policy', [PageController::class, 'privacyAndPolicy'])->name('dynamicPage.privacyAndPolicy');
Route::get('/page/terms-and-condation', [PageController::class, 'termsCndCondation'])->name('dynamicPage.termsCndCondation');
