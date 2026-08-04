<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_post_a_review(): void
    {
        $product = Product::factory()->create();

        $response = $this->post(route('reviews.store', $product), ['rating' => 5]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_authenticated_user_can_post_a_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store', $product), [
            'rating' => 4,
            'comment' => 'Muy buena relación precio/rendimiento.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 4,
        ]);
    }

    public function test_rating_must_be_between_1_and_5(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 6]);

        $response->assertSessionHasErrors('rating');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_posting_a_second_review_updates_the_existing_one_instead_of_duplicating(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 3]);
        $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 5, 'comment' => 'Cambié de opinión.']);

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => 5,
        ]);
    }

    public function test_product_average_rating_and_count_are_computed_correctly(): void
    {
        $product = Product::factory()->create();
        Review::factory()->for($product)->create(['rating' => 5]);
        Review::factory()->for($product)->create(['rating' => 3]);

        $this->assertSame(4.0, $product->averageRating());
        $this->assertSame(2, $product->reviewsCount());
    }
}
