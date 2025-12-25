<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // Blade directive for client-side i18n: @t('key', 'Fallback text')
        Blade::directive('t', function ($expression) {
            // Accepts two params: key, fallback (fallback is optional)
            // Renders: <span data-i18n="key">fallback</span>
            $expression = trim($expression, '()');
            $parts = explode(',', $expression, 2);
            $key = trim($parts[0]);
            $fallback = isset($parts[1]) ? trim($parts[1]) : $key;
            return "<?php echo '<span data-i18n=' . $key . '>' . trim($fallback, '\'\"') . '</span>'; ?>";
        });
    }
}
