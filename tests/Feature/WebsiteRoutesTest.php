<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebsiteRoutesTest extends TestCase
{
    public function test_core_and_preserved_pages_return_200(): void
    {
        $routes = [
            '/',
            '/about',
            '/reviews',
            '/contact',
            '/privacy-policy',
            '/services',
            '/service-areas',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee('application/ld+json', false);
            $response->assertSee('HousePainter', false);
        }
    }

    public function test_all_service_silo_pages_render_with_faq_schema(): void
    {
        foreach (array_keys(config('services_data')) as $slug) {
            $response = $this->get("/services/{$slug}");
            $response->assertOk();
            $response->assertSee('FAQPage', false);
            $response->assertSee('$0', false);
        }

        $this->get('/services/non-existent-service')->assertNotFound();
    }

    public function test_all_service_area_pages_render_properly(): void
    {
        foreach (array_keys(config('areas_data')) as $slug) {
            $response = $this->get("/service-areas/{$slug}");
            $response->assertOk();
            $response->assertSee('FAQPage', false);
        }

        $this->get('/service-areas/unknown-city')->assertNotFound();
    }

    public function test_dynamic_sitemap_xml_contains_all_urls(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('/services/exterior-house-painting', false);
        $response->assertSee('/service-areas/stone-oak', false);
        $response->assertSee('/privacy-policy', false);
    }
}
