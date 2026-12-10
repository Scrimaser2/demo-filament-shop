<?php

declare(strict_types=1);

namespace App\Modules\Cart\Domain\Entities;

use DomainException;

final readonly class CartItem
{
    public function __construct(
        public int $productId,
        public string $name,
        public string $slug,
        public int $priceMinor,
        public string $currency,
        public string $unit,
        public int $quantity,
        public ?string $image = null,
    ) {
        if ($productId <= 0 || $priceMinor <= 0 || $quantity <= 0) {
            throw new DomainException('A cart item must have a product, positive price and quantity.');
        }
    }

    public function withQuantity(int $quantity): self
    {
        return new self($this->productId, $this->name, $this->slug, $this->priceMinor, $this->currency, $this->unit, $quantity, $this->image);
    }

    public function subtotalMinor(): int
    {
        return $this->priceMinor * $this->quantity;
    }
}
