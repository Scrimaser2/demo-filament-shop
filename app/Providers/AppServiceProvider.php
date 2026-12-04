<?php

namespace App\Providers;

use App\Modules\Cart\Application\Contracts\CartStore;
use App\Modules\Cart\Infrastructure\SessionCartStore;
use App\Modules\Catalog\Application\Contracts\CatalogQueries;
use App\Modules\Catalog\Domain\Contracts\ProductRepository;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\EloquentCatalogQueries;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\EloquentProductRepository;
use App\Modules\Orders\Application\Contracts\OrderPlacement;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\EloquentOrderPlacement;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CatalogQueries::class, EloquentCatalogQueries::class);
        $this->app->bind(ProductRepository::class, EloquentProductRepository::class);
        $this->app->bind(CartStore::class, SessionCartStore::class);
        $this->app->bind(OrderPlacement::class, EloquentOrderPlacement::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
