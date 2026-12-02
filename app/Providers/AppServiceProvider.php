<?php

namespace App\Providers;

use App\Services\LocaleService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Blade::directive('pst', function ($expression) {
            return "<?php echo e(\\App\\Services\\LocaleService::translate({$expression})); ?>";
        });

        View::share('supportedLocales', LocaleService::SUPPORTED);
    }
}
