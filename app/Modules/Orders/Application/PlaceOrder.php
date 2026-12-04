<?php

declare(strict_types=1);

namespace App\Modules\Orders\Application;

use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Cart\Domain\Entities\Cart;
use App\Modules\Orders\Application\Contracts\OrderPlacement;
use App\Modules\Orders\Application\DTO\CheckoutDetails;
use App\Modules\Orders\Domain\Entities\Order;
use DomainException;

final readonly class PlaceOrder
{
    public function __construct(private CartStore $cart, private OrderPlacement $orders) {}

    public function execute(CheckoutDetails $details): Order
    {
        $existing = $this->orders->findByIdempotencyKey($details->idempotencyKey);
        if ($existing !== null) {
            return $existing;
        }

        $cart = $this->cart->get();
        if ($cart->items === []) {
            throw new DomainException('Your cart is empty.');
        }

        $order = $this->orders->place($details, $cart);
        $this->cart->save(new Cart);

        return $order;
    }
}
