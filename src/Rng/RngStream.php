<?php

declare(strict_types=1);

namespace Rng;

use Random\Engine\Mt19937;
use Random\Randomizer;
use Rng\Exceptions\RngException;

class RngStream
{
    private const int CHANCE_SCALE = 1_000_000;

    private int $rollIndex = 0;

    private readonly Randomizer $randomizer;

    public function __construct(
        int $seed,
        private readonly string $streamName,
        private readonly bool $logging = false,
    ) {
        $engine = new Mt19937($seed);
        $this->randomizer = new Randomizer($engine);
    }

    public function int(int $min, int $max): int
    {
        if ($min > $max) {
            throw RngException::invalidIntRange($min, $max);
        }

        $this->rollIndex++;
        $result = $this->randomizer->getInt($min, $max);

        if ($this->logging) {
            $this->log('int', ['min' => $min, 'max' => $max], $result);
        }

        return $result;
    }

    public function chance(float $probability): bool
    {
        $p = max(0.0, min(1.0, $probability));
        $threshold = (int) round($p * self::CHANCE_SCALE);
        $roll = $this->randomizer->getInt(1, self::CHANCE_SCALE);

        $this->rollIndex++;
        $result = $roll <= $threshold;

        if ($this->logging) {
            $this->log('chance', ['probability' => $probability], $result);
        }

        return $result;
    }

    public function pick(array $items): mixed
    {
        if ($items === []) {
            throw RngException::emptyPickArray();
        }

        $keys = $this->randomizer->pickArrayKeys($items, 1);
        $key = $keys[0];
        $result = $items[$key];

        $this->rollIndex++;

        if ($this->logging) {
            $this->log('pick', ['key' => $key], $result);
        }

        return $result;
    }

    private function log(string $type, array $params, mixed $result): void
    {
        if (function_exists('app') && app()->bound(RngAuditLog::class)) {
            app(RngAuditLog::class)->push(
                $this->streamName,
                $this->rollIndex,
                $type,
                $params,
                $result,
            );
        }
    }
}
