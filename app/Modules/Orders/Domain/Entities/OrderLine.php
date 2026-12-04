<?php

declare(strict_types=1);

namespace App\Modules\Orders\Domain\Entities;

use DomainException;

final readonly class OrderLine
{
    public function __construct(
        public ?int $productId,
        public string $name,
        public string $sku,
        public string $unit,
        public int $priceMinor,
        public int $quantity,
    ) {
        if ($name === '' || $priceMinor <= 0 || $quantity <= 0) {
            throw new DomainException('Order lines require a name, positive price and quantity.');
        }
    }

    public function totalMinor(): int
    {
        return $this->priceMinor * $this->quantity;
    }
}
