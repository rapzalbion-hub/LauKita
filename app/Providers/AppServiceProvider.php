<?php

namespace App\Providers;

use App\Services\CancellationService;
use App\Services\FinanceService;
use App\Services\HppCalculationService;
use App\Services\IngredientCalculationService;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ProductionService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HppCalculationService::class);
        $this->app->singleton(OrderService::class);
        $this->app->singleton(PaymentService::class);
        $this->app->singleton(CancellationService::class);
        $this->app->singleton(IngredientCalculationService::class);
        $this->app->singleton(ProductionService::class);
        $this->app->singleton(InventoryService::class);
        $this->app->singleton(FinanceService::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();
    }
}
