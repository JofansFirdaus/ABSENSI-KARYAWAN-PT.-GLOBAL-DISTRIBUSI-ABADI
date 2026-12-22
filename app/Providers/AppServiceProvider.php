<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $appUrlHost = parse_url(config('app.url'), PHP_URL_HOST);
        $isProductionDomain = $appUrlHost === 'ptglobaldistribusiabadi.my.id';

        if ($this->app->environment('production') || $isProductionDomain) {
            URL::forceScheme('https');
        }
    }
}
