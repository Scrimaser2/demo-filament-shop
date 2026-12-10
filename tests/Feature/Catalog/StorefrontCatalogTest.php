<?php

namespace Tests\Feature\Catalog;

use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class StorefrontCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_categories_and_featured_products(): void
    {
        $this->seed(CatalogSeeder::class);

        $this->get(route('home'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('storefront/Home')
            ->has('categories', 6)
            ->has('products'));
    }

    public function test_catalog_filters_by_category_and_hides_unpublished_products(): void
    {
        $this->seed(CatalogSeeder::class);
        $category = DB::table('catalog_categories')->where('name', 'Инструменты')->first();
        $productId = DB::table('catalog_products')->where('category_id', $category->id)->min('id');
        DB::table('catalog_products')->where('id', $productId)->update(['published' => false]);

        $this->get(route('catalog.index', ['category' => $category->slug]))
            ->assertOk()->assertInertia(fn ($page) => $page
            ->component('storefront/Catalog')
            ->where('storefrontCategories.3.slug', $category->slug)
            ->has('products', 5)
            ->where('products.0.category', 'Инструменты'));
    }

    public function test_product_page_returns_not_found_for_unknown_product(): void
    {
        $this->get(route('catalog.show', ['slug' => 'missing-product']))->assertNotFound();
    }

    public function test_product_page_passes_all_selected_gallery_images_to_the_storefront(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        $images = ['/images/products/DEMO-001.jpg', '/images/products/DEMO-002.jpg'];
        DB::table('catalog_products')->where('id', $product->id)->update([
            'image' => $images[0],
            'images' => json_encode($images, JSON_THROW_ON_ERROR),
        ]);

        $this->get(route('catalog.show', ['slug' => $product->slug]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('storefront/Product')
                ->where('product.images', $images));
    }

    public function test_guest_can_add_a_product_to_the_session_cart(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        $productId = (int) $product->id;

        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 2])
            ->assertRedirect();
        $this->get(route('cart.index'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('storefront/Cart')
            ->where('quantity', 2)
            ->has('items', 1)
            ->where('items.0.image', $product->image)
            ->where('items.0.stock', $product->stock));
    }

    public function test_guest_can_edit_cart_quantity_but_cannot_exceed_stock(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        $productId = (int) $product->id;
        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 1]);

        $this->patch(route('cart.items.update', ['productId' => $productId]), ['quantity' => 3])
            ->assertRedirect();
        $this->get(route('cart.index'))->assertInertia(fn ($page) => $page->where('items.0.quantity', 3));

        $this->from(route('cart.index'))
            ->patch(route('cart.items.update', ['productId' => $productId]), ['quantity' => $product->stock + 1])
            ->assertSessionHasErrors('quantity');

        $this->get(route('cart.index'))->assertInertia(fn ($page) => $page->where('items.0.quantity', 3));
    }

    public function test_guest_cannot_add_more_units_than_stock(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = (int) DB::table('catalog_products')->value('id');

        $this->from(route('catalog.index'))->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 99])
            ->assertSessionHasErrors('quantity');
    }

    public function test_guest_cannot_increment_the_same_line_past_available_stock(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = (int) DB::table('catalog_products')->orderBy('stock')->value('id');

        $this->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 4]);
        $this->from(route('catalog.index'))->post(route('cart.items.store'), ['product_id' => $productId, 'quantity' => 2])
            ->assertSessionHasErrors('quantity');
        $this->get(route('cart.index'))->assertInertia(fn ($page) => $page->where('quantity', 4));
    }
}
