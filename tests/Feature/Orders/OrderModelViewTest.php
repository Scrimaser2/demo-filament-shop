<?php

namespace Tests\Feature\Orders;

use App\Filament\Resources\OrderModels\Pages\ViewOrderModel;
use App\Filament\Resources\OrderModels\Pages\ListOrderModels;
use App\Models\User;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

final class OrderModelViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_order_details_and_composition_in_separate_tabs(): void
    {
        $this->seed(CatalogSeeder::class);

        $product = DB::table('catalog_products')->first();
        $order = OrderModel::query()->create([
            'number' => 'KTESTORDER01',
            'idempotency_key' => 'test-order-tab-key',
            'customer_name' => 'Иван Строитель',
            'email' => 'ivan@example.test',
            'phone' => '+7 900 000-00-00',
            'address' => 'Москва, улица Примерная, 1',
            'total_minor' => 117800,
            'status' => 'new',
        ]);
        $order->lines()->create([
            'product_id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'unit' => $product->unit,
            'price_minor' => $product->price_minor,
            'quantity' => 2,
            'total_minor' => 117800,
        ]);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin');

        Livewire::test(ViewOrderModel::class, ['record' => $order->getKey()])
            ->assertSee('Заказ')
            ->assertSee('Состав заказа')
            ->assertSee('Покупатель')
            ->assertSee('Иван Строитель')
            ->assertSee('Товар')
            ->assertSee('Артикул')
            ->assertSee('Количество')
            ->assertSee('Цена за шт.')
            ->assertSee('Сумма')
            ->assertSee($product->sku)
            ->assertSee($product->name)
            ->assertSee('2 '.$product->unit)
            ->assertSee('1 178,00 ₽');
    }

    public function test_orders_table_sorts_by_newest_first_and_exposes_sortable_columns(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin, 'admin');

        $table = Livewire::test(ListOrderModels::class)->instance()->getTable();

        self::assertSame('created_at', $table->getDefaultSortColumn());
        self::assertSame('desc', $table->getDefaultSortDirection());

        foreach (['number', 'user.name', 'customer_name', 'phone', 'total_minor', 'status', 'created_at'] as $column) {
            self::assertTrue($table->getColumn($column)->isSortable(), "Expected [{$column}] to be sortable.");
        }
    }
}
