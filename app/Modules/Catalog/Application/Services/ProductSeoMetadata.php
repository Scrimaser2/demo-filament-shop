<?php

declare(strict_types=1);

namespace App\Modules\Catalog\Application\Services;

final class ProductSeoMetadata
{
    /** @return array{title: string, description: string} */
    public static function make(
        ?string $name,
        ?string $description,
        ?string $metaTitle,
        ?string $metaDescription,
    ): array {
        $name = trim((string) $name);
        $description = trim((string) $description);
        $metaTitle = trim((string) $metaTitle);
        $metaDescription = trim((string) $metaDescription);

        return [
            'title' => $metaTitle !== '' ? $metaTitle : ($name === '' ? 'Мастерюга' : $name.' — Мастерюга'),
            'description' => $metaDescription !== '' ? $metaDescription : $description,
        ];
    }
}
