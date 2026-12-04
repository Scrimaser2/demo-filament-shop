<?php

declare(strict_types=1);

namespace App\Modules\Cart\Application;

use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Catalog\Domain\Contracts\ProductRepository;
use DomainException;

final readonly class UpdateCartItemQuantity
{
    public function __construct(private CartStore $cart, private ProductRepository $products) {}

    public function execute(int $productId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > 99) {
            throw new DomainException('Choose a quantity between 1 and 99.');
        }

        $product = $this->products->findById($productId);
        if ($product === null || ! $product->isPurchasable() || $quantity > $product->stock) {
            throw new DomainException('The requested quantity is not available.');
        }

        $this->cart->save($this->cart->get()->setQuantity($productId, $quantity));
    }
}
