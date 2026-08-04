<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_renders_valid_xml_with_the_correct_content_type(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $response->getContent());
    }

    public function test_sitemap_includes_active_products_and_categories(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee(route('products.show', $product), false);
        $response->assertSee(route('products.index', ['category' => $category->slug]), false);
    }

    public function test_sitemap_excludes_inactive_products(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertDontSee(route('products.show', $product), false);
    }
}
