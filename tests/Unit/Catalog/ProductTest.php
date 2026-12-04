<?php

namespace Tests\Unit\Catalog;

use App\Modules\Catalog\Domain\Entities\Product;
use App\Modules\Catalog\Domain\ValueObjects\Money;
use DomainException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProductTest extends TestCase
{
    #[Test]
    public function a_published_product_is_purchasable_only_with_stock(): void
    {
        $inStock = $this->product(stock: 2, published: true);
        $unavailable = $this->product(stock: 0, published: true);
        $draft = $this->product(stock: 2, published: false);

        self::assertTrue($inStock->isPurchasable());
        self::assertFalse($unavailable->isPurchasable());
        self::assertFalse($draft->isPurchasable());
    }

    #[Test]
    public function old_price_must_be_higher_than_the_current_price(): void
    {
        $this->expectException(DomainException::class);

        $this->product(oldPrice: new Money(10000));
    }

    private function product(int $stock = 3, bool $published = true, ?Money $oldPrice = null): Product
    {
        return new Product(1, 'Цемент', 'cement', 'CEM-01', 'Для строительства', 1,
            Money::positive(10000), $oldPrice, 'мешок', $stock, null, $published);
    }
}
