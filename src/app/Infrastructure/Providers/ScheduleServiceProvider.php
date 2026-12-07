<?php

declare(strict_types=1);

namespace App\Infrastructure\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class ScheduleServiceProvider extends ServiceProvider
{
    public function boot(Schedule $schedule): void
    {
        // Sin tareas programadas por defecto en este boilerplate.
    }
}
