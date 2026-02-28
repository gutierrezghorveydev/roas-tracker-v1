<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// IMPORTANTE: Debes importar estas clases para que el contenedor las reconozca
use App\Services\Ai\AiManager;
use App\Services\Ai\Drivers\GeminiProvider;
use App\Services\Ai\Drivers\GroqProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Senior Tip: Usamos singletons para servicios que no mantienen estado
        $this->app->singleton(AiManager::class, function ($app) {
            return new AiManager(
                new GeminiProvider(),
                new GroqProvider()
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Paginator::useTailwind();
    }
}