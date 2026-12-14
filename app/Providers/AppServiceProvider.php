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
use Illuminate\Support\Facades\URL;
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

        $isVercel = (bool) env('VERCEL', false);
        if ($isVercel || (app()->environment('production') && str_starts_with((string) config('app.url'), 'https://'))) {
            URL::forceScheme('https');
        }

        if ($isVercel) {
            $dompdfDir = '/tmp/dompdf';
            $dompdfFontsDir = $dompdfDir . '/fonts';
            if (! is_dir($dompdfFontsDir)) {
                @mkdir($dompdfFontsDir, 0777, true);
            }

            config([
                'dompdf.options.temp_dir' => $dompdfDir,
                'dompdf.options.font_dir' => $dompdfFontsDir,
                'dompdf.options.font_cache' => $dompdfFontsDir,
                'dompdf.options.log_output_file' => null,
            ]);
        }
    }
}
