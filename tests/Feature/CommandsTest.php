<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Rng\Commands\RngAuditCommand;
use Rng\Commands\RngSeedCommand;
use Rng\Commands\RngTestSeedCommand;
use Rng\RngManager;

mutates(RngSeedCommand::class);
mutates(RngAuditCommand::class);
mutates(RngTestSeedCommand::class);

beforeEach(function () {
    $this->envPath = base_path('.env');
    $this->envBackup = null;
    if (File::exists($this->envPath)) {
        $this->envBackup = File::get($this->envPath);
    } else {
        File::put($this->envPath, '');
    }
});

afterEach(function () {
    if ($this->envBackup !== null) {
        File::put($this->envPath, $this->envBackup);
    } elseif (File::exists($this->envPath)) {
        File::delete($this->envPath);
    }
});

it('rng:seed fails when env file not found', function () {
    File::delete($this->envPath);

    $this->artisan('rng:seed', ['seed' => 12345])
        ->assertFailed()
        ->expectsOutputToContain('.env file not found');
});

it('rng:seed sets RNG_MASTER_SEED in env', function () {
    File::put($this->envPath, "APP_NAME=Test\n");

    $this->artisan('rng:seed', ['seed' => 12345])
        ->assertSuccessful();

    $content = File::get($this->envPath);
    expect($content)->toContain('RNG_MASTER_SEED=12345');
    expect(preg_match('/^RNG_MASTER_SEED=12345$/m', $content))->toBe(1);
});

it('rng:seed updates existing RNG_MASTER_SEED', function () {
    File::put($this->envPath, "APP_NAME=Test\nRNG_MASTER_SEED=999\n");

    $this->artisan('rng:seed', ['seed' => 54321])
        ->assertSuccessful();

    $content = File::get($this->envPath);
    expect(preg_match('/^RNG_MASTER_SEED=54321$/m', $content))->toBe(1);
    expect(preg_match('/^RNG_MASTER_SEED=999$/m', $content))->toBe(0);
});

it('rng:audit shows message when logging disabled', function () {
    config(['rng.logging' => false]);

    $this->artisan('rng:audit')
        ->assertSuccessful()
        ->expectsOutputToContain('disabled');
});

it('rng:audit shows message when no rolls logged yet', function () {
    config(['rng.logging' => true]);
    app(\Rng\RngAuditLog::class)->clear();

    $this->artisan('rng:audit')
        ->assertSuccessful()
        ->expectsOutputToContain('No RNG rolls logged');
});

it('rng:audit shows rolls when logging enabled', function () {
    config(['rng.logging' => true]);
    config(['rng.default_master_seed' => 12345]);

    $manager = app(RngManager::class);
    $stream = $manager->for('combat');
    $roll = $stream->int(1, 20);
    $hit = $stream->chance(0.5);
    $item = $stream->pick(['a', 'b', 'c']);

    $auditLog = app(\Rng\RngAuditLog::class);
    $entries = $auditLog->all();
    expect($entries)->toHaveCount(3)
        ->and($entries[0])->toMatchArray(['stream' => 'combat', 'type' => 'int'])
        ->and($entries[0]['result'])->toBe($roll)
        ->and($entries[1])->toMatchArray(['stream' => 'combat', 'type' => 'chance'])
        ->and($entries[1]['result'])->toBe($hit)
        ->and($entries[2])->toMatchArray(['stream' => 'combat', 'type' => 'pick'])
        ->and($entries[2]['result'])->toBe($item);

    $this->artisan('rng:audit')
        ->assertSuccessful()
        ->expectsOutputToContain('combat');
});

it('rng:test-seed outputs seed and deterministic roll sequence', function () {
    $manager = new RngManager(42);
    $stream = $manager->for('test-seed');
    $expectedRolls = array_map(fn () => $stream->int(1, 20), range(1, 5));

    $this->artisan('rng:test-seed', ['seed' => 42])
        ->assertSuccessful()
        ->expectsOutputToContain('Seed: 42')
        ->expectsOutputToContain('['.implode(', ', $expectedRolls).']');
});

it('rng:test-seed uses config default when no seed provided', function () {
    config(['rng.default_master_seed' => 99999]);

    $manager = new RngManager(99999);
    $stream = $manager->for('test-seed');
    $expectedRolls = array_map(fn () => $stream->int(1, 20), range(1, 5));

    $this->artisan('rng:test-seed')
        ->assertSuccessful()
        ->expectsOutputToContain('Seed: 99999')
        ->expectsOutputToContain('['.implode(', ', $expectedRolls).']');
});
