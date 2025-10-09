<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User\User;
use App\Services\AtolQueueService;
use App\Services\AuthRedisService;
use App\Services\DateTimeService;
use App\Services\OrderItemService;
use App\Services\DishRouteCardService;
use App\Services\ReportFinanceService;
use App\Services\WarehouseDocumentIncomingService;
use App\Services\ZReportService;
use Illuminate\Container\Container;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Orchid\Support\Facades\Dashboard;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Dashboard::useModel(
            \Orchid\Platform\Models\User::class,
            User::class,
        );

        JsonResource::withoutWrapping();
    }
}
