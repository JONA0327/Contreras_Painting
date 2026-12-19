<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Preserved & Core Pages
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [LeadController::class, 'store'])->name('lead.store');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');

// Silo de Servicios
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Silo de Áreas de Servicio
Route::get('/service-areas', [AreaController::class, 'index'])->name('areas.index');
Route::get('/service-areas/{slug}', [AreaController::class, 'show'])->name('areas.show');

// Dynamic SEO Sitemap (spatie/laravel-sitemap)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
