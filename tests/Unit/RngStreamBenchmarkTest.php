<?php

declare(strict_types=1);

use Rng\RngManager;

it('completes 1M int rolls in under 2 seconds', function () {
    $manager = new RngManager(42);
    $stream = $manager->for('benchmark');
    $start = hrtime(true);
    for ($i = 0; $i < 1_000_000; $i++) {
        $stream->int(1, 100);
    }
    $elapsed = (hrtime(true) - $start) / 1e9;
    expect($elapsed)->toBeLessThan(2.0);
});
