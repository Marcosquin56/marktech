<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_filters_products_by_name(): void
    {
        Product::factory()->create(['name' => 'AMD Ryzen 5 5600', 'is_active' => true]);
        Product::factory()->create(['name' => 'Intel Core i5-13400F', 'is_active' => true]);

        $response = $this->get('/?q=Ryzen');

        $response->assertOk();
        $response->assertSee('AMD Ryzen 5 5600');
        $response->assertDontSee('Intel Core i5-13400F');
    }

    public function test_category_filter_only_shows_products_from_that_category(): void
    {
        $cpus = Category::factory()->create(['name' => 'Procesadores']);
        $gpus = Category::factory()->create(['name' => 'Tarjetas Gráficas']);

        Product::factory()->create(['name' => 'Ryzen 7', 'category_id' => $cpus->id, 'is_active' => true]);
        Product::factory()->create(['name' => 'RTX 4070', 'category_id' => $gpus->id, 'is_active' => true]);

        $response = $this->get('/?category='.$cpus->slug);

        $response->assertOk();
        $response->assertSee('Ryzen 7');
        $response->assertDontSee('RTX 4070');
    }

    public function test_inactive_products_are_not_listed(): void
    {
        Product::factory()->create(['name' => 'Producto Descontinuado', 'is_active' => false]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Producto Descontinuado');
    }
}
