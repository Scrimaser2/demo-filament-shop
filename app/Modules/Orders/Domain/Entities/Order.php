<?php

declare(strict_types=1);

namespace App\Modules\Orders\Domain\Entities;

use App\Modules\Orders\Domain\Enums\OrderStatus;
use DomainException;

final readonly class Order
{
    /** @param array<int, OrderLine> $lines */
    public function __construct(
        public ?int $id,
        public string $number,
        public string $idempotencyKey,
        public string $customerName,
        public string $email,
        public string $phone,
        public string $address,
        public array $lines,
        public int $totalMinor,
        public OrderStatus $status = OrderStatus::New,
    ) {
        if (trim($customerName) === '' || trim($email) === '' || trim($phone) === '' || trim($address) === '') {
            throw new DomainException('Order customer details are required.');
        }

        if ($lines === [] || $totalMinor <= 0) {
            throw new DomainException('An order must contain at least one priced item.');
        }

        if (array_sum(array_map(fn (OrderLine $line): int => $line->totalMinor(), $lines)) !== $totalMinor) {
            throw new DomainException('Order total must match its line totals.');
        }
    }
}
