<?php

declare(strict_types=1);

use Rng\Exceptions\RngException;
use Rng\RngManager;
use Rng\RngStream;

mutates(RngManager::class);

beforeEach(function () {
    $this->manager = new RngManager(12345, false, []);
});

it('creates RngManager with valid seed', function () {
    $manager = new RngManager(12345);
    expect($manager)->toBeInstanceOf(RngManager::class);
});

it('throws for invalid seed', function () {
    new RngManager(2147483648);
})->throws(RngException::class);

it('returns RngStream for valid stream', function () {
    $stream = $this->manager->for('combat');
    expect($stream)->toBeInstanceOf(RngStream::class);
});

it('throws for unknown stream when enabled_streams is set', function () {
    $manager = new RngManager(12345, false, ['combat', 'seeding']);
    $manager->for('unknown');
})->throws(RngException::class, "RNG stream 'unknown' is not in the enabled streams list");

it('allows any stream when enabled_streams is empty', function () {
    $stream = $this->manager->for('any_stream_name');
    expect($stream)->toBeInstanceOf(RngStream::class);
});

it('throws when master seed is null', function () {
    $manager = new RngManager(null);
    $manager->for('combat');
})->throws(RngException::class, 'Master seed is required');

it('derives deterministic seed for same master and stream', function () {
    $seed1 = $this->manager->deriveSeed('combat');
    $seed2 = $this->manager->deriveSeed('combat');
    expect($seed1)->toBe($seed2);
});

it('derives different seeds for different streams', function () {
    $seedCombat = $this->manager->deriveSeed('combat');
    $seedSeeding = $this->manager->deriveSeed('seeding');
    expect($seedCombat)->not->toBe($seedSeeding);
});

it('derives non-zero seed', function () {
    $seed = $this->manager->deriveSeed('combat');
    expect($seed)->not->toBe(0);
});

it('derives seed within valid 31-bit positive range', function () {
    $seed = $this->manager->deriveSeed('combat');
    expect($seed)->toBeGreaterThanOrEqual(1)
        ->and($seed)->toBeLessThanOrEqual(0x7FFFFFFF);
});
