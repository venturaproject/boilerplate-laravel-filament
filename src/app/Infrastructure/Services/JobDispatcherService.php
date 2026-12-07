<?php

declare(strict_types=1);

namespace App\Infrastructure\Services;

use Illuminate\Bus\PendingBatch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Bus;

class JobDispatcherService
{
    public function dispatch(mixed $job): void
    {
        Bus::dispatch($job);
    }

    public function dispatchNow(mixed $job): mixed
    {
        return Bus::dispatchSync($job);
    }

    /**
     * @param  array<ShouldQueue>  $jobs
     */
    public function batch(array $jobs): PendingBatch
    {
        return Bus::batch($jobs);
    }

    public function dispatchAfterResponse(mixed $job): void
    {
        Bus::dispatchAfterResponse($job);
    }
}
