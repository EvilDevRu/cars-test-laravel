<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use League\Tactician\CommandBus;
use League\Tactician\Handler\CommandHandlerMiddleware;
use League\Tactician\Handler\CommandNameExtractor\ClassNameExtractor;
use League\Tactician\Handler\MethodNameInflector\HandleInflector;
use League\Tactician\Container\ContainerLocator;

class TacticianServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CommandBus::class, function ($app) {
            $config = config('tactician.handlers', []);

            $middleware = [
                new CommandHandlerMiddleware(
                    new ClassNameExtractor(),
                    new ContainerLocator(
                        $app,
                        $config
                    ),
                    new HandleInflector()
                )
            ];

            return new CommandBus($middleware);
        });
    }
}
