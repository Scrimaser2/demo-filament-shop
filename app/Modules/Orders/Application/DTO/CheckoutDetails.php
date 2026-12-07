<?php

declare(strict_types=1);

namespace App\Modules\Orders\Application\DTO;

final readonly class CheckoutDetails
{
    public function __construct(
        public string $idempotencyKey,
        public string $customerName,
        public string $email,
        public string $phone,
        public string $address,
        public ?int $userId = null,
    ) {}
}
