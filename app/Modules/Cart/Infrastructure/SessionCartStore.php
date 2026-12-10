<?php

declare(strict_types=1);

namespace App\Modules\Cart\Infrastructure;

use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Cart\Domain\Entities\Cart;
use App\Modules\Cart\Domain\Entities\CartItem;
use Illuminate\Contracts\Session\Session;

final readonly class SessionCartStore implements CartStore
{
    private const KEY = 'storefront.cart';

    public function __construct(private Session $session) {}

    public function get(): Cart
    {
        $items = $this->session->get(self::KEY, []);

        return new Cart(array_values(array_map(fn (array $item): CartItem => new CartItem(...$item), $items)));
    }

    public function save(Cart $cart): void
    {
        $this->session->put(self::KEY, array_map(fn (CartItem $item): array => [
            'productId' => $item->productId,
            'name' => $item->name,
            'slug' => $item->slug,
            'priceMinor' => $item->priceMinor,
            'currency' => $item->currency,
            'unit' => $item->unit,
            'quantity' => $item->quantity,
            'image' => $item->image,
        ], $cart->items));
    }
}
