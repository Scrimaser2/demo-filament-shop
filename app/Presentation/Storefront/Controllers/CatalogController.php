<?php

declare(strict_types=1);

namespace App\Presentation\Storefront\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Application\Contracts\CatalogQueries;
use App\Modules\Catalog\Application\Services\ProductSeoMetadata;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

final class CatalogController extends Controller
{
    public function __construct(private readonly CatalogQueries $catalog) {}

    public function home(): InertiaResponse
    {
        return Inertia::render('storefront/Home', [
            'categories' => $this->catalog->categories(),
            'products' => $this->catalog->featured(),
        ]);
    }

    public function index(Request $request): InertiaResponse
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:120'],
            'q' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:popular,price_asc,price_desc'],
            'page' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);

        $listing = $this->catalog->products(
            $filters['category'] ?? null,
            $filters['q'] ?? null,
            $filters['sort'] ?? 'popular',
            (int) ($filters['page'] ?? 1),
            12,
        );

        return Inertia::render('storefront/Catalog', [
            'categories' => $this->catalog->categories(),
            'products' => $listing->items,
            'pagination' => [
                'total' => $listing->total,
                'currentPage' => $listing->currentPage,
                'lastPage' => $listing->lastPage,
                'perPage' => $listing->perPage,
            ],
            'filters' => ['category' => $filters['category'] ?? '', 'q' => $filters['q'] ?? '', 'sort' => $filters['sort'] ?? 'popular'],
        ]);
    }

    public function show(string $slug): InertiaResponse
    {
        $product = $this->catalog->product($slug);
        abort_if($product === null, 404);

        return Inertia::render('storefront/Product', [
            'product' => $product,
            'seo' => ProductSeoMetadata::make($product->name, $product->description, $product->metaTitle, $product->metaDescription),
            'preview' => false,
        ]);
    }

    public function preview(Request $request, int $productId): SymfonyResponse
    {
        $admin = $request->user('admin');
        abort_unless($admin && $admin->canAccessPanel(Filament::getPanel('admin')), 403);

        $product = $this->catalog->productForPreview($productId);
        abort_if($product === null, 404);

        $response = Inertia::render('storefront/Product', [
            'product' => $product,
            'seo' => ProductSeoMetadata::make($product->name, $product->description, $product->metaTitle, $product->metaDescription),
            'preview' => true,
            'previewOptions' => $this->catalog->productPreviewOptions(),
        ])->toResponse($request);

        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'");

        return $response;
    }
}
