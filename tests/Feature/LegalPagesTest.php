<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public function test_terms_page_is_reachable(): void
    {
        $this->get('/terminos')->assertOk()->assertSee('Términos y condiciones');
    }

    public function test_privacy_page_is_reachable(): void
    {
        $this->get('/privacidad')->assertOk()->assertSee('Política de privacidad');
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->assertStringContainsString('Sitemap:', file_get_contents(public_path('robots.txt')));
    }
}
