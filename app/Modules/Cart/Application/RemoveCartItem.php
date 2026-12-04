<?php

declare(strict_types=1);

namespace App\Modules\Cart\Application;

use App\Modules\Cart\Application\Contracts\CartStore;

final readonly class RemoveCartItem
{
    public function __construct(private CartStore $cart) {}

    public function execute(int $productId): void
    {
        $this->cart->save($this->cart->get()->remove($productId));
    }
}
