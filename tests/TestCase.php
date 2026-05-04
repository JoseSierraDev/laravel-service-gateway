<?php

namespace LaravelServiceGateway\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use LaravelServiceGateway\LaravelServiceGatewayServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            LaravelServiceGatewayServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Configuración básica si es necesaria
    }
}
