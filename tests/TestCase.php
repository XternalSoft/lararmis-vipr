<?php

namespace Xternalsoft\LararmisVipr\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Xternalsoft\LararmisVipr\LararmisViprServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LararmisViprServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        config()->set('lararmis-vipr.base_url', 'https://silkapi.us1.app.silk.security');
        config()->set('lararmis-vipr.client_id', 'test_client_id');
        config()->set('lararmis-vipr.client_secret', 'test_client_secret');
        config()->set('lararmis-vipr.token', 'test_token');
    }
}
