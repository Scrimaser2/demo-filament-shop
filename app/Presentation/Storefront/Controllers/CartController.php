<?php

declare(strict_types=1);

namespace App\Presentation\Storefront\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cart\Application\AddProductToCart;
use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Cart\Application\RemoveCartItem;
use App\Modules\Cart\Application\UpdateCartItemQuantity;
use App\Modules\Cart\Domain\Entities\CartItem;
use App\Modules\Catalog\Domain\Contracts\ProductRepository;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class CartController extends Controller
{
    public function __construct(private readonly CartStore $cart) {}

    public function index(ProductRepository $products): Response
    {
        $cart = $this->cart->get();
        $items = array_map(static function (CartItem $item) use ($products): array {
            $product = $products->findById($item->productId);

            return [
                'productId' => $item->productId,
                'name' => $item->name,
                'slug' => $item->slug,
                'image' => $item->image ?? $product?->image,
                'priceMinor' => $item->priceMinor,
                'currency' => $item->currency,
                'quantity' => $item->quantity,
                'stock' => $product?->stock ?? $item->quantity,
            ];
        }, $cart->items);

        return Inertia::render('storefront/Cart', [
            'items' => $items,
            'totalMinor' => $cart->totalMinor(),
            'quantity' => $cart->quantity(),
        ]);
    }

    public function store(Request $request, AddProductToCart $add): RedirectResponse
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'min:1'], 'quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        try {
            $add->execute((int) $data['product_id'], (int) $data['quantity']);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['quantity' => $exception->getMessage()]);
        }

        return Redirect::back()->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, int $productId, UpdateCartItemQuantity $update): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        try {
            $update->execute($productId, (int) $data['quantity']);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['quantity' => $exception->getMessage()]);
        }

        return Redirect::route('cart.index');
    }

    public function destroy(int $productId, RemoveCartItem $remove): RedirectResponse
    {
        $remove->execute($productId);

        return Redirect::route('cart.index');
    }
}
