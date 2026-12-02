<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::post('/audit', [LandingController::class, 'audit'])->name('audit.store');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/markets', [PageController::class, 'markets'])->name('markets');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::get('/markets/{country}', [CatalogController::class, 'market'])->whereIn('country', ['uae', 'usa', 'uk', 'canada'])->name('markets.show');
Route::get('/terms', [CatalogController::class, 'terms'])->name('terms');
Route::get('/cookies', [CatalogController::class, 'cookies'])->name('cookies');
Route::get('/pricing', [CatalogController::class, 'pricing'])->name('pricing');
Route::get('/how-we-work', [CatalogController::class, 'howWeWork'])->name('how');
Route::get('/technologies', [CatalogController::class, 'technologies'])->name('technologies');
Route::get('/hire', [CatalogController::class, 'hireIndex'])->name('hire.index');
Route::get('/hire/{slug}', [CatalogController::class, 'hireShow'])->name('hire.show');
Route::get('/engagement/{slug}', [CatalogController::class, 'engagementShow'])->name('engagement.show');
Route::get('/industries', [CatalogController::class, 'industriesIndex'])->name('industries.index');
Route::get('/industries/{slug}', [CatalogController::class, 'industriesShow'])->name('industries.show');

Route::get('/services',[ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
