<?php

declare(strict_types=1);

namespace Rng;

class RngAuditLog
{
    /** @var array<int, array{stream: string, index: int, type: string, params: array, result: mixed}> */
    private array $entries = [];

    public function push(string $stream, int $index, string $type, array $params, mixed $result): void
    {
        $this->entries[] = [
            'stream' => $stream,
            'index' => $index,
            'type' => $type,
            'params' => $params,
            'result' => $result,
        ];
    }

    /**
     * @return array<int, array{stream: string, index: int, type: string, params: array, result: mixed}>
     */
    public function all(): array
    {
        return $this->entries;
    }

    public function clear(): void
    {
        $this->entries = [];
    }
}
