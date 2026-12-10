<?php

namespace Tests\Unit\Cart;

use App\Modules\Cart\Domain\Entities\Cart;
use App\Modules\Cart\Domain\Entities\CartItem;
use DomainException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CartTest extends TestCase
{
    #[Test]
    public function adding_the_same_product_increments_a_single_line(): void
    {
        $cart = (new Cart)->add($this->item(2))->add($this->item(3));

        self::assertCount(1, $cart->items);
        self::assertSame(5, $cart->items[0]->quantity);
        self::assertSame(5000, $cart->totalMinor());
    }

    #[Test]
    public function a_cart_item_requires_a_positive_quantity(): void
    {
        $this->expectException(DomainException::class);
        $this->item(0);
    }

    #[Test]
    public function changing_quantity_preserves_the_product_thumbnail(): void
    {
        $item = new CartItem(1, 'Цемент', 'cement', 1000, 'RUB', 'мешок', 2, '/images/cement.jpg');

        self::assertSame('/images/cement.jpg', $item->withQuantity(4)->image);
    }

    private function item(int $quantity): CartItem
    {
        return new CartItem(1, 'Цемент', 'cement', 1000, 'RUB', 'мешок', $quantity);
    }
}
