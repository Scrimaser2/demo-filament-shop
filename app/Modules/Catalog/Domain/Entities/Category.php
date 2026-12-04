<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Domain\Entities;

use DomainException;

final readonly class Category
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $slug,
        public string $description,
        public int $position,
        public bool $published,
        public ?int $parentId = null,
    ) {
        if (trim($name) === '' || trim($slug) === '') {
            throw new DomainException('Category name and slug are required.');
        }

        if ($parentId !== null && $id !== null && $parentId === $id) {
            throw new DomainException('A category cannot be its own parent.');
        }

        if ($position < 0) {
            throw new DomainException('Category position cannot be negative.');
        }
    }
}
