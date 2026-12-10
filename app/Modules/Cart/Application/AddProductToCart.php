<?php

declare(strict_types=1);

namespace App\Modules\Cart\Application;

use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Cart\Domain\Entities\CartItem;
use App\Modules\Catalog\Domain\Contracts\ProductRepository;
use DomainException;

final readonly class AddProductToCart
{
    public function __construct(private CartStore $cart, private ProductRepository $products) {}

    public function execute(int $productId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > 99) {
            throw new DomainException('Choose a quantity between 1 and 99.');
        }

        $product = $this->products->findById($productId);
        if ($product === null || ! $product->isPurchasable()) {
            throw new DomainException('This product is not available for purchase.');
        }

        $cart = $this->cart->get();
        $existingQuantity = 0;
        foreach ($cart->items as $item) {
            if ($item->productId === $productId) {
                $existingQuantity = $item->quantity;
                break;
            }
        }

        if ($quantity + $existingQuantity > $product->stock) {
            throw new DomainException('The requested quantity exceeds the available stock.');
        }

        $this->cart->save($cart->add(new CartItem(
            $productId, $product->name, $product->slug, $product->price->minor,
            $product->price->currency, $product->unit, $quantity, $product->image,
        )));
    }
}
