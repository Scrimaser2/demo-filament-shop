<?php

declare(strict_types=1);

namespace App\Presentation\Storefront\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Orders\Application\Contracts\OrderPlacement;
use App\Modules\Orders\Application\DTO\CheckoutDetails;
use App\Modules\Orders\Application\PlaceOrder;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class CheckoutController extends Controller
{
    public function __construct(private readonly CartStore $cart, private readonly OrderPlacement $orders) {}

    public function index(Request $request): Response|RedirectResponse
    {
        $cart = $this->cart->get();
        if ($cart->items === []) {
            return Redirect::route('cart.index');
        }

        $key = (string) Str::uuid();
        $request->session()->put('checkout_key', $key);

        return Inertia::render('storefront/Checkout', [
            'items' => $cart->items,
            'totalMinor' => $cart->totalMinor(),
            'checkoutKey' => $key,
        ]);
    }

    public function store(Request $request, PlaceOrder $placeOrder): RedirectResponse
    {
        $data = $request->validate([
            'checkout_key' => ['required', 'string', 'size:36'],
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:500'],
        ]);
        $key = (string) $request->session()->get('checkout_key', '');
        if ($key === '' || ! hash_equals($key, $data['checkout_key'])) {
            throw ValidationException::withMessages(['checkout_key' => 'Обновите страницу оформления заказа.']);
        }

        try {
            $order = $placeOrder->execute(new CheckoutDetails(
                $key, $data['name'], $data['email'], $data['phone'], $data['address'], $request->user()?->id,
            ));
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['order' => $exception->getMessage()]);
        }

        return Redirect::route('orders.show', ['number' => $order->number]);
    }

    public function show(string $number): Response
    {
        $order = $this->orders->findByNumber($number);
        abort_if($order === null, 404);

        return Inertia::render('storefront/OrderConfirmation', ['order' => $order]);
    }
}
