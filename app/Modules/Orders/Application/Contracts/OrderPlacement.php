<?php

declare(strict_types=1);

namespace App\Modules\Orders\Application\Contracts;

use App\Modules\Cart\Domain\Entities\Cart;
use App\Modules\Orders\Application\DTO\CheckoutDetails;
use App\Modules\Orders\Domain\Entities\Order;

interface OrderPlacement
{
    public function place(CheckoutDetails $details, Cart $cart): Order;

    public function findByIdempotencyKey(string $key): ?Order;

    public function findByNumber(string $number): ?Order;
}
