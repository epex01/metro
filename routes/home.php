<?php

use App\Http\Controllers\AutoTaskController;
use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;

if (version_compare(PHP_VERSION, '7.1.0', '>=')) {
    // Ignores notices and reports all other kinds... and warnings
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
    // error_reporting(E_ALL ^ E_WARNING); // Maybe this is enough
}

//cron url
Route::get('/cron', [AutoTaskController::class, 'autotopup'])->name('cron');
//Front Pages Route
Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('terms', [HomePageController::class, 'terms'] )->name('terms');
Route::get('privacy',[HomePageController::class, 'privacy'])->name('privacy');
Route::get('about', [HomePageController::class, 'about'])->name('about');
Route::get('contact',[HomePageController::class, 'contact'])->name('contact');
Route::get('policy',[HomePageController::class, 'terms'])->name('terms');
Route::get('faqs', [HomePageController::class, 'faq'])->name('faq');
Route::get('affiliate_program', [HomePageController::class, 'pricing'])->name('affiliate_program');
Route::get('licences', [HomePageController::class, 'licences'])->name('licences');
Route::get('risk', [HomePageController::class, 'risk'])->name('risk');
Route::get('safety', [HomePageController::class, 'safety'])->name('safety');
Route::get('service', [HomePageController::class, 'service'])->name('service');
Route::get('start_guide', [HomePageController::class, 'trading'])->name('start_guide');
Route::get('verify',[HomePageController::class,'verify']);
Route::post('codeverify', [HomePageController::class, 'codeverify'])->name('codeverify');
