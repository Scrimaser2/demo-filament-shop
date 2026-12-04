<?php

declare(strict_types=1);

namespace App\Modules\Cart\Application\Contracts;

use App\Modules\Cart\Domain\Entities\Cart;

interface CartStore
{
    public function get(): Cart;

    public function save(Cart $cart): void;
}
