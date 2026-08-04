<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CheckoutWizardTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_redirects_to_the_cart_when_the_cart_is_empty(): void
    {
        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->assertRedirect(route('cart.index'));
    }

    public function test_next_step_requires_contact_details(): void
    {
        $this->fillCart();

        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->set('step', 2)
            ->set('shipping_phone', '')
            ->call('nextStep')
            ->assertHasErrors(['shipping_phone' => 'required'])
            ->assertSet('step', 2);
    }

    public function test_it_advances_through_all_steps_with_valid_data(): void
    {
        $this->fillCart();

        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->set('shipping_name', 'Test User')
            ->set('shipping_phone', '+54 9 11 5555-5555')
            ->call('nextStep')
            ->assertSet('step', 2)
            ->call('nextStep')
            ->assertSet('step', 3)
            ->set('shipping_method', 'pickup')
            ->call('nextStep')
            ->assertSet('step', 4);
    }

    public function test_invalid_coupon_sets_an_error_and_does_not_apply(): void
    {
        $this->fillCart();

        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->set('coupon_input', 'NOEXISTE')
            ->call('applyCoupon')
            ->assertSet('applied_coupon', null)
            ->assertSet('coupon_error', fn ($error) => ! empty($error));
    }

    public function test_valid_coupon_gets_applied(): void
    {
        $this->fillCart();
        $coupon = Coupon::factory()->create(['code' => 'DESCUENTO10']);

        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->set('coupon_input', 'descuento10')
            ->call('applyCoupon')
            ->assertSet('applied_coupon', 'DESCUENTO10')
            ->assertSet('coupon_error', null);
    }

    public function test_removing_a_coupon_clears_the_applied_state(): void
    {
        $this->fillCart();
        Coupon::factory()->create(['code' => 'DESCUENTO10']);

        Livewire::actingAs(User::factory()->create())
            ->test('checkout-wizard')
            ->set('coupon_input', 'DESCUENTO10')
            ->call('applyCoupon')
            ->assertSet('applied_coupon', 'DESCUENTO10')
            ->call('removeCoupon')
            ->assertSet('applied_coupon', null);
    }

    private function fillCart(): void
    {
        $product = Product::factory()->create(['price' => 100, 'stock' => 5]);
        app(Cart::class)->add($product->id, 1);
    }
}
