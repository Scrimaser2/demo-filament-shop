<?php

namespace Tests\Feature\Catalog;

use App\Filament\Resources\CatalogProducts\Pages\EditCatalogProduct;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

final class ProductPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_preview_an_unpublished_product_without_side_effects(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        DB::table('catalog_products')->where('id', $product->id)->update([
            'published' => false,
            'meta_title' => 'Заголовок для поиска',
            'meta_description' => 'Описание для поиска',
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin, 'admin')->get(route('catalog.preview', ['productId' => $product->id]));

        $response->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'")
            ->assertInertia(fn ($page) => $page
                ->component('storefront/Product')
                ->where('preview', true)
                ->where('seo.title', 'Заголовок для поиска')
                ->where('seo.description', 'Описание для поиска'));

        $this->assertDatabaseHas('catalog_products', [
            'id' => $product->id,
            'published' => false,
            'stock' => $product->stock,
        ]);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_cannot_open_product_preview(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = DB::table('catalog_products')->value('id');

        $this->get(route('catalog.preview', ['productId' => $productId]))->assertRedirect();
    }

    public function test_non_admin_user_cannot_open_product_preview(): void
    {
        $this->seed(CatalogSeeder::class);
        $productId = DB::table('catalog_products')->value('id');
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'admin')
            ->get(route('catalog.preview', ['productId' => $productId]))
            ->assertForbidden();
    }

    public function test_unpublished_product_remains_hidden_from_public_route(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        DB::table('catalog_products')->where('id', $product->id)->update(['published' => false]);

        $this->get(route('catalog.show', ['slug' => $product->slug]))->assertNotFound();
    }

    public function test_public_page_uses_saved_seo_values_and_generated_fallbacks(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->where('published', true)->first();

        $this->get(route('catalog.show', ['slug' => $product->slug]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('storefront/Product')
                ->where('preview', false)
                ->where('seo.title', $product->name.' — Мастерюга')
                ->where('seo.description', $product->description));
    }

    public function test_admin_can_save_seo_metadata_on_a_product_with_an_old_price(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->whereNotNull('old_price_minor')->first();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin');

        Livewire::test(EditCatalogProduct::class, ['record' => $product->id])
            ->fillForm([
                'meta_title' => 'Обновлённый SEO заголовок',
                'meta_description' => 'Обновлённое SEO описание товара.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('catalog_products', [
            'id' => $product->id,
            'meta_title' => 'Обновлённый SEO заголовок',
            'meta_description' => 'Обновлённое SEO описание товара.',
            'price_minor' => $product->price_minor,
            'old_price_minor' => $product->old_price_minor,
        ]);
    }

    public function test_admin_can_save_multiple_gallery_images_and_choose_a_separate_main_image(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = DB::table('catalog_products')->first();
        $admin = User::factory()->create(['is_admin' => true]);
        $images = ['/images/products/DEMO-001.jpg', '/images/products/DEMO-002.jpg'];

        $this->actingAs($admin, 'admin');

        Livewire::test(EditCatalogProduct::class, ['record' => $product->id])
            ->fillForm([
                'images' => $images,
                'image' => $images[1],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $savedProduct = DB::table('catalog_products')->where('id', $product->id)->first();
        self::assertSame($images, json_decode($savedProduct->images, true, flags: JSON_THROW_ON_ERROR));
        self::assertSame($images[1], $savedProduct->image);
    }
}
