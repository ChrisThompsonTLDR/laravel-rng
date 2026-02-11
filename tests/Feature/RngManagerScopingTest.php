<?php

declare(strict_types=1);

use Rng\RngManager;

it('yields deterministic streams via container when config default_master_seed is set', function () {
    config(['rng.default_master_seed' => 42]);

    $manager = app(RngManager::class);
    $stream = $manager->for('combat');
    $firstRun = [
        $stream->int(1, 20),
        $stream->int(1, 20),
        $stream->chance(0.5),
    ];

    $manager2 = app(RngManager::class);
    $stream2 = $manager2->for('combat');
    $secondRun = [
        $stream2->int(1, 20),
        $stream2->int(1, 20),
        $stream2->chance(0.5),
    ];

    expect($secondRun)->toBe($firstRun);
});

it('isolates streams when using container-resolved manager', function () {
    config(['rng.default_master_seed' => 12345]);

    $manager = app(RngManager::class);
    $combat = $manager->for('combat');
    $seeding = $manager->for('seeding');

    $combatFirst = $combat->int(1, 100);
    $seedingFirst = $seeding->int(1, 100);

    expect($combatFirst)->not->toBe($seedingFirst);
});
