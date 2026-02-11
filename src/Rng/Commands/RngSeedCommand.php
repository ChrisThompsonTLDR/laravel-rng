<?php

declare(strict_types=1);

namespace Rng\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RngSeedCommand extends Command
{
    protected $signature = 'rng:seed {seed : The master seed value}';

    protected $description = 'Set RNG_MASTER_SEED in .env for deterministic RNG';

    public function handle(): int
    {
        $seed = (int) $this->argument('seed');
        $envPath = base_path('.env');

        if (! File::exists($envPath)) {
            $this->error('.env file not found.');

            return self::FAILURE;
        }

        $content = File::get($envPath);

        if (preg_match('/^RNG_MASTER_SEED=.*$/m', $content)) {
            $content = preg_replace('/^RNG_MASTER_SEED=.*$/m', "RNG_MASTER_SEED={$seed}", $content);
        } else {
            $content = rtrim($content)."\n\nRNG_MASTER_SEED={$seed}\n";
        }

        File::put($envPath, $content);

        $this->info("RNG_MASTER_SEED={$seed} has been set in .env.");

        return self::SUCCESS;
    }
}
