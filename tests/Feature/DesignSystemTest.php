<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shell_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('NCIIT CAMPUS');
        $response->assertSee('Skip to main content');
        $response->assertSee('Explore Our Courses');
        $response->assertSee('Top Categories');
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('Colombo Central Campus');
    }

    public function test_design_system_page_is_not_found(): void
    {
        $response = $this->get('/design-system');

        $response->assertNotFound();
    }

    public function test_mobile_navigation_markup_is_present(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        // Verify Alpine.js state attributes for mobile navigation
        $response->assertSee('mobileNavOpen', false);
        $response->assertSee('aria-label="Toggle mobile menu"', false);
    }
}
