<?php

declare(strict_types=1);

namespace Rng\Commands;

use Illuminate\Console\Command;
use Rng\RngManager;

class RngTestSeedCommand extends Command
{
    protected $signature = 'rng:test-seed {seed? : Optional master seed (default: 42 or RNG_MASTER_SEED)}';

    protected $description = 'Output a deterministic seed and sample roll sequence for fixtures/tests';

    public function handle(): int
    {
        $seed = $this->argument('seed') !== null
            ? (int) $this->argument('seed')
            : (config('rng.default_master_seed') ?? 42);

        $manager = new RngManager($seed);
        $stream = $manager->for('test-seed');

        $rolls = [];
        for ($i = 0; $i < 5; $i++) {
            $rolls[] = $stream->int(1, 20);
        }

        $this->line("Seed: {$seed}");
        $this->line('['.implode(', ', $rolls).']');

        return self::SUCCESS;
    }
}
