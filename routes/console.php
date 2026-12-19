<?php

use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Artisan;

Artisan::command('sitemap:generate', function () {
    $sitemap = app(SitemapController::class)->buildSitemap();
    $sitemap->writeToFile(public_path('sitemap.xml'));
    $this->info('Sitemap generated successfully at public/sitemap.xml');
})->purpose('Generate static sitemap.xml for contreraspaintingservices.com');
