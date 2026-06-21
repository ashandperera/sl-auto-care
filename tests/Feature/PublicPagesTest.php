<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, ServiceSeeder::class]);
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/services', '/gallery', '/about', '/contact', '/privacy', '/booking-notice', '/book'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_services_come_from_database(): void
    {
        $service = Service::query()->active()->first();
        $this->get('/services')->assertOk()->assertSee($service->name);
        $this->get('/services/'.$service->slug)->assertOk()->assertSee($service->name);
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /staff');
    }

    public function test_security_headers_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_missing_page_returns_custom_404(): void
    {
        $this->get('/does-not-exist')->assertNotFound()->assertSee('Page not found');
    }
}
