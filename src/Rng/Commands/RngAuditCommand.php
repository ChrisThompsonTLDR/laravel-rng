<?php

declare(strict_types=1);

namespace Rng\Commands;

use Illuminate\Console\Command;
use Rng\RngAuditLog;

class RngAuditCommand extends Command
{
    protected $signature = 'rng:audit';

    protected $description = 'View recent RNG roll logs (when logging is enabled)';

    public function handle(RngAuditLog $auditLog): int
    {
        if (! config('rng.logging', false)) {
            $this->warn('RNG logging is disabled. Set RNG_LOGGING=true or logging=true in config/rng.php to enable.');

            return self::SUCCESS;
        }

        $entries = $auditLog->all();

        if ($entries === []) {
            $this->info('No RNG rolls logged yet.');

            return self::SUCCESS;
        }

        $rows = [];
        foreach ($entries as $entry) {
            $rows[] = [
                $entry['stream'],
                $entry['index'],
                $entry['type'],
                json_encode($entry['params']),
                is_bool($entry['result']) ? ($entry['result'] ? 'true' : 'false') : (string) $entry['result'],
            ];
        }

        $this->table(
            ['Stream', 'Index', 'Type', 'Params', 'Result'],
            $rows,
        );

        return self::SUCCESS;
    }
}
