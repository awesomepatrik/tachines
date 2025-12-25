<?php

namespace App\Console;

use App\Models\SyncData;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        foreach (SyncData::where(['status' => true])->get() as $item) {
            //Uncomment this line for testing
            //$schedule->command("sync:xml {$item->user_id}");

            $schedule->command("sync:xml {$item->id}")->cron($item->frequency->cron_text)->withoutOverlapping();
        }

        $schedule->command('currency:update -o')->hourly();
        $schedule->command('adsexpiration:update')->daily();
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
