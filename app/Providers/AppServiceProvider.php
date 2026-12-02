<?php

namespace App\Providers;

use App\Services\LocaleService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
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
        if (request()->header('x-forwarded-proto') === 'https' || app()->environment('production')) {
            URL::forceScheme('https');
        }

        Blade::directive('pst', function ($expression) {
            return "<?php echo e(\\App\\Services\\LocaleService::translate({$expression})); ?>";
        });

        View::share('supportedLocales', LocaleService::SUPPORTED);
    }
}
