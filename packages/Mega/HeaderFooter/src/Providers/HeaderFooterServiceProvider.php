<?php

namespace Mega\HeaderFooter\Providers;

use Illuminate\Support\ServiceProvider;

class HeaderFooterServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views/', 'headerfooter');
        //$this->app->register(EventServiceProvider::class);
        $this->loadRoutesFrom(__DIR__.'/../routes/routes.php');
        $this->app->register(\Mega\HeaderFooter\Providers\EventServiceProvider::class);
    }

    public function boot() {}
}
