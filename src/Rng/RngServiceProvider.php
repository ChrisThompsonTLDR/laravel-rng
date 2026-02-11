<?php

declare(strict_types=1);

namespace Rng;

use Illuminate\Support\ServiceProvider;

class RngServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../../config/rng.php',
            'rng',
        );

        $this->app->singleton(RngAuditLog::class);

        $this->app->singleton(RngManager::class, function (\Illuminate\Contracts\Foundation\Application $app) {
            $config = $app['config']['rng'];

            return new RngManager(
                masterSeed: $config['default_master_seed'] ?? null,
                logging: $config['logging'] ?? false,
                enabledStreams: $config['enabled_streams'] ?? [],
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../../config/rng.php' => $this->app->configPath('rng.php'),
            ], 'rng-config');

            $this->commands([
                Commands\RngSeedCommand::class,
                Commands\RngAuditCommand::class,
                Commands\RngTestSeedCommand::class,
            ]);
        }
    }
}
