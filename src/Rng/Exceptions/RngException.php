<?php

declare(strict_types=1);

namespace Rng\Exceptions;

use Exception;

class RngException extends Exception
{
    public static function invalidSeed(int $seed): self
    {
        return new self("Invalid RNG seed: {$seed}. Seed must be in range [-2147483648, 2147483647].");
    }

    public static function invalidStream(string $stream): self
    {
        return new self("RNG stream '{$stream}' is not in the enabled streams list.");
    }

    public static function masterSeedRequired(): self
    {
        return new self('Master seed is required for deterministic RNG. Set RNG_MASTER_SEED in .env or pass to RngManager.');
    }

    public static function emptyPickArray(): self
    {
        return new self('Cannot pick from an empty array.');
    }

    public static function invalidIntRange(int $min, int $max): self
    {
        return new self("Invalid int range: min ({$min}) must be less than or equal to max ({$max}).");
    }
}
