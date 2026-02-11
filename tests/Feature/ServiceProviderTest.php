<?php

declare(strict_types=1);

use Rng\RngManager;
use Rng\RngServiceProvider;

mutates(RngServiceProvider::class);

it('resolves RngManager from container', function () {
    config(['rng.default_master_seed' => 12345]);

    $manager = app(RngManager::class);
    expect($manager)->toBeInstanceOf(RngManager::class);

    $stream = $manager->for('combat');
    $roll = $stream->int(1, 20);
    expect($roll)->toBeGreaterThanOrEqual(1)->and($roll)->toBeLessThanOrEqual(20);
});

it('merges rng config', function () {
    $config = config('rng');

    expect($config)->toHaveKeys(['default_master_seed', 'enabled_streams', 'logging']);
    expect($config['enabled_streams'])->toBeArray();
    expect($config['logging'])->toBeBool();
});

it('publishes rng config', function () {
    $publishedPath = config_path('rng.php');

    $this->artisan('vendor:publish', ['--tag' => 'rng-config'])
        ->assertSuccessful();

    expect($publishedPath)->toBeFile();

    $published = require $publishedPath;
    expect($published)->toHaveKeys(['default_master_seed', 'enabled_streams', 'logging']);
    expect($published['enabled_streams'])->toBeArray();
});
