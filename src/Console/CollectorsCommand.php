<?php

declare(strict_types=1);

namespace Mindtwo\Monitoring\Laravel\Console;

use Illuminate\Console\Command;
use Mindtwo\Monitoring\Contracts\Collector;
use Mindtwo\Monitoring\Contracts\ExplainsSupport;
use Mindtwo\Monitoring\Monitor;
use Throwable;

final class CollectorsCommand extends Command
{
    protected $signature = 'monitoring:collectors';

    protected $description = 'List the registered monitoring collectors and whether they are supported here';

    public function handle(Monitor $monitor): int
    {
        $rows = [];

        foreach ($monitor->collectors() as $key => $collector) {
            try {
                $supported = $collector->supported();
            } catch (Throwable $exception) {
                $rows[] = [$key, get_class($collector), '<error>error</error>', $exception->getMessage()];

                continue;
            }

            $rows[] = [
                $key,
                get_class($collector),
                $supported ? '<info>yes</info>' : '<comment>no</comment>',
                $supported ? '' : (string) $this->reason($collector),
            ];
        }

        $this->table(['Key', 'Collector', 'Supported', 'Reason'], $rows);

        return self::SUCCESS;
    }

    private function reason(Collector $collector): ?string
    {
        try {
            return $collector instanceof ExplainsSupport ? $collector->unsupportedReason() : null;
        } catch (Throwable $exception) {
            return null;
        }
    }
}
