<?php

declare(strict_types=1);

namespace Rng;

use Rng\Exceptions\RngException;

class RngManager
{
    private const int SEED_MIN = -2147483648;

    private const int SEED_MAX = 2147483647;

    public function __construct(
        private ?int $masterSeed = null,
        private readonly bool $logging = false,
        private readonly array $enabledStreams = [],
    ) {
        if ($masterSeed !== null && ($masterSeed < self::SEED_MIN || $masterSeed > self::SEED_MAX)) {
            throw RngException::invalidSeed($masterSeed);
        }
    }

    public function for(string $stream): RngStream
    {
        if ($this->enabledStreams !== [] && ! in_array($stream, $this->enabledStreams, true)) {
            throw RngException::invalidStream($stream);
        }

        if ($this->masterSeed === null) {
            throw RngException::masterSeedRequired();
        }

        $seed = $this->deriveSeed($stream);

        return new RngStream($seed, $stream, $this->logging);
    }

    public function deriveSeed(string $stream): int
    {
        $input = "{$this->masterSeed}:{$stream}";
        $hash = crc32($input);

        $seed = $hash & 0x7FFFFFFF;

        return $seed === 0 ? 1 : $seed;
    }
}
