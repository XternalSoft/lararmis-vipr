<?php

namespace Xternalsoft\LararmisVipr;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class LararmisViprServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('lararmis-vipr')
            ->hasConfigFile();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(LararmisVipr::class, function ($app) {
            return new LararmisVipr(
                baseUrl: config('lararmis-vipr.base_url', 'https://silkapi.us1.app.silk.security'),
                clientId: config('lararmis-vipr.client_id'),
                clientSecret: config('lararmis-vipr.client_secret'),
                token: config('lararmis-vipr.token')
            );
        });
    }
}
