<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Lunar\Admin\Filament\Resources\ProductResource\Pages\EditProduct;
use Lunar\Admin\Support\Facades\LunarPanel;
use Lunar\Models\Product;
use App\Support\Lunar\Extensions\ProductListPageExtension;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        LunarPanel::register();
        EditProduct::class;
        LunarPanel::panel(fn ($panel) => $panel)->extensions([
            \Lunar\Admin\Filament\Resources\ProductResource\Pages\ListProducts::class => [
                ProductListPageExtension::class,
            ],
        ]);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
