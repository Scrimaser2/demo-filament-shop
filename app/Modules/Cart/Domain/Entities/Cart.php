<?php

declare(strict_types=1);

namespace App\Modules\Cart\Domain\Entities;

use DomainException;

final readonly class Cart
{
    /** @param list<CartItem> $items */
    public function __construct(public array $items = [])
    {
        $ids = array_map(fn (CartItem $item): int => $item->productId, $items);
        if (count($ids) !== count(array_unique($ids))) {
            throw new DomainException('A product can appear only once in the cart.');
        }
    }

    public function add(CartItem $item): self
    {
        foreach ($this->items as $existing) {
            if ($existing->productId === $item->productId) {
                return new self(array_map(
                    fn (CartItem $current): CartItem => $current->productId === $item->productId
                        ? $current->withQuantity($current->quantity + $item->quantity)
                        : $current,
                    $this->items,
                ));
            }
        }

        return new self([...$this->items, $item]);
    }

    public function setQuantity(int $productId, int $quantity): self
    {
        if ($quantity <= 0) {
            throw new DomainException('Cart quantity must be a positive integer.');
        }

        $items = array_map(
            fn (CartItem $item): CartItem => $item->productId === $productId ? $item->withQuantity($quantity) : $item,
            $this->items,
        );

        return new self($items);
    }

    public function remove(int $productId): self
    {
        return new self(array_values(array_filter($this->items, fn (CartItem $item): bool => $item->productId !== $productId)));
    }

    public function totalMinor(): int
    {
        return array_sum(array_map(fn (CartItem $item): int => $item->subtotalMinor(), $this->items));
    }

    public function quantity(): int
    {
        return array_sum(array_map(fn (CartItem $item): int => $item->quantity, $this->items));
    }
}
