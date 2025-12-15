<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('database:backup')->weekly();

        // $schedule->command('inspire')->hourly();
        $schedule->command('site:connection')->everyMinute()->withoutOverlapping();
        $schedule->command('save:tallydata')->dailyAt('06:05');
        // $schedule->command('shift:message')->everyMinute()->withoutOverlapping();
        $schedule->command('price:schedule')->everyMinute()->withoutOverlapping();
        $schedule->command('cancel:oldorders')->dailyAt('12:05');
        $schedule->command('discount:check')->dailyAt('04:05');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
