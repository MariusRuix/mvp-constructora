<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('dinero', fn ($e) => "<?php echo e(\\App\\Support\\Formato::dinero($e)); ?>");
        Blade::directive('pct', fn ($e) => "<?php echo e(\\App\\Support\\Formato::pct($e)); ?>");
        Blade::directive('puntos', fn ($e) => "<?php echo e(\\App\\Support\\Formato::puntos($e)); ?>");
    }
}
