<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Master Seed
    |--------------------------------------------------------------------------
    |
    | The master seed used for deterministic RNG. When set, all streams
    | derive their seeds from this value. When null, streams use random
    | seeding (non-deterministic). Set via RNG_MASTER_SEED env.
    |
    */
    'default_master_seed' => env('RNG_MASTER_SEED') !== null
        ? (int) env('RNG_MASTER_SEED')
        : null,

    /*
    |--------------------------------------------------------------------------
    | Enabled Streams
    |--------------------------------------------------------------------------
    |
    | List of allowed stream names. When empty, all streams are allowed.
    | When non-empty, only streams in this list can be used via for().
    |
    */
    'enabled_streams' => [],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | When true, each roll is logged for audit. Use rng:audit to view.
    |
    */
    'logging' => env('RNG_LOGGING', false),
];
