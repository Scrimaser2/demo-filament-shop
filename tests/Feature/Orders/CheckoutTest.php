<?php

namespace Tests\Feature\Orders;

use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_places_order_with_price_snapshot_and_reserves_stock(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = (int) DB::table('catalog_products')->value('id');
        $initialStock = (int) DB::table('catalog_products')->where('id', $productId)->value('stock');
        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 2]);
        $this->get(route('checkout.index'))->assertOk()->assertInertia(fn ($page) => $page->component('storefront/Checkout'));
        $key = (string) session('checkout_key');
        $data = ['checkout_key' => $key, 'name' => 'Иван Строитель', 'email' => 'ivan@example.test', 'phone' => '+7 900 000-00-00', 'address' => 'Москва, улица Примерная, 1'];

        $response = $this->post(route('checkout.store'), $data)->assertRedirect();
        $orderNumber = basename($response->headers->get('Location'));
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_lines', 1);
        $this->assertSame($initialStock - 2, (int) DB::table('catalog_products')->where('id', $productId)->value('stock'));
        $this->assertSame(2, (int) DB::table('order_lines')->value('quantity'));
        $this->get(route('orders.show', ['number' => $orderNumber]))->assertOk()->assertInertia(fn ($page) => $page->component('storefront/OrderConfirmation'));
        $this->get(route('cart.index'))->assertInertia(fn ($page) => $page->where('quantity', 0));
    }

    public function test_retrying_checkout_with_the_same_key_does_not_create_a_second_order(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = (int) DB::table('catalog_products')->value('id');
        $initialStock = (int) DB::table('catalog_products')->where('id', $productId)->value('stock');
        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 1]);
        $this->get(route('checkout.index'));
        $key = (string) session('checkout_key');
        $data = ['checkout_key' => $key, 'name' => 'Иван Строитель', 'email' => 'ivan@example.test', 'phone' => '+7 900 000-00-00', 'address' => 'Москва, улица Примерная, 1'];

        $this->post(route('checkout.store'), $data)->assertRedirect();
        $this->post(route('checkout.store'), $data)->assertRedirect();

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_lines', 1);
        $this->assertSame($initialStock - 1, (int) DB::table('catalog_products')->where('id', $productId)->value('stock'));
    }

    public function test_checkout_does_not_place_order_when_stock_was_taken(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = (int) DB::table('catalog_products')->value('id');
        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 2]);
        $this->get(route('checkout.index'));
        $key = (string) session('checkout_key');
        DB::table('catalog_products')->where('id', $productId)->update(['stock' => 1]);

        $this->post(route('checkout.store'), ['checkout_key' => $key, 'name' => 'Иван', 'email' => 'ivan@example.test', 'phone' => '900', 'address' => 'Москва'])
            ->assertSessionHasErrors('order');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_lines', 0);
        $this->assertSame(1, (int) DB::table('catalog_products')->where('id', $productId)->value('stock'));
    }
}
