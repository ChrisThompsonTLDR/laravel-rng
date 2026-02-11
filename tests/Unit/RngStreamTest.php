<?php

declare(strict_types=1);

use Rng\Exceptions\RngException;
use Rng\RngManager;
use Rng\RngStream;

mutates(RngStream::class);

it('produces deterministic int sequence', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('combat');

    $results = [
        $stream->int(1, 20),
        $stream->int(1, 20),
        $stream->int(1, 20),
    ];

    expect($results)->toBe([10, 6, 17]);
    foreach ($results as $r) {
        expect($r)->toBeGreaterThanOrEqual(1)->and($r)->toBeLessThanOrEqual(20);
    }
});

it('produces deterministic chance results', function () {
    $manager = new RngManager(99999);
    $stream = $manager->for('chance_test');

    $results = [
        $stream->chance(0.5),
        $stream->chance(0.5),
        $stream->chance(0.0),
        $stream->chance(1.0),
    ];

    expect($results)->toBe([false, false, false, true]);
});

it('produces deterministic pick results', function () {
    $manager = new RngManager(42);
    $stream = $manager->for('pick_test');

    $items = ['a', 'b', 'c', 'd', 'e'];
    $picked = $stream->pick($items);

    expect($picked)->toBe('c')
        ->and($picked)->toBeIn($items);
});

it('pick returns sole item when array has one element', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('single_pick');

    $picked = $stream->pick(['only_one']);

    expect($picked)->toBe('only_one');
});

it('different streams produce different sequences', function () {
    $manager = new RngManager(12345);
    $stream1 = $manager->for('combat');
    $stream2 = $manager->for('seeding');

    $a1 = $stream1->int(1, 100);
    $a2 = $stream2->int(1, 100);

    expect($a1)->not->toBe($a2);
});

it('chance 0 always returns false', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('chance_zero');
    expect($stream->chance(0))->toBeFalse()
        ->and($stream->chance(0))->toBeFalse();
});

it('chance 1 always returns true', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('chance_one');
    expect($stream->chance(1))->toBeTrue()
        ->and($stream->chance(1))->toBeTrue();
});

it('chance clamps probability outside 0-1', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('chance_clamp');
    expect($stream->chance(-0.5))->toBeFalse()
        ->and($stream->chance(1.5))->toBeTrue();
});

it('throws for empty pick array', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('combat');
    $stream->pick([]);
})->throws(RngException::class, 'Cannot pick from an empty array');

it('throws for invalid int range', function () {
    $manager = new RngManager(12345);
    $stream = $manager->for('combat');
    $stream->int(20, 1);
})->throws(RngException::class);

it('produces identical output across 100 runs for same seed', function () {
    $masterSeed = 42;
    $firstRun = [];
    $manager = new RngManager($masterSeed);
    $stream = $manager->for('determinism_test');
    for ($i = 0; $i < 10; $i++) {
        $firstRun[] = $stream->int(1, 100);
        $firstRun[] = $stream->chance(0.5);
        $firstRun[] = $stream->pick(['a', 'b', 'c']);
    }
    for ($run = 0; $run < 99; $run++) {
        $manager = new RngManager($masterSeed);
        $stream = $manager->for('determinism_test');
        for ($i = 0; $i < 10; $i++) {
            expect($stream->int(1, 100))->toBe($firstRun[$i * 3]);
            expect($stream->chance(0.5))->toBe($firstRun[$i * 3 + 1]);
            expect($stream->pick(['a', 'b', 'c']))->toBe($firstRun[$i * 3 + 2]);
        }
    }
});
