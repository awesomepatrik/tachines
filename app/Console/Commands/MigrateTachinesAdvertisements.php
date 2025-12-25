<?php

namespace App\Console\Commands;

use App\Jobs\JobMigrationAdvertisement;
use App\Models\Advertisement;
use Illuminate\Console\Command;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Bus;

class MigrateTachinesAdvertisements extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:advertisements';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        set_time_limit(0);
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $offset = 0;
        $limit = 300;
        $jobs = [];
        $count = 1;

       Advertisement::query()->delete();
        while ($offset <= 87000) {
            if ($offset == 0)
                $url = 'https://lastbilbasen.dk/piranyaplatform/data/Vehicle.json?api_version=3&depth=4&offset=' . $offset . '&limit=' . $limit;
            else {
                $currentOffset = $offset + 1;
                $currentLimit = $limit - 1;
                $url = 'https://lastbilbasen.dk/piranyaplatform/data/Vehicle.json?api_version=3&depth=4&offset=' . $currentOffset . '&limit=' . $currentLimit;
            }

            $jobs[] = new JobMigrationAdvertisement($url);
//                JobMigrationAdvertisement::dispatch($url);

            $offset = $offset + $limit;
            $count ++;
        }

        Bus::chain($jobs)->dispatch();
        $this->info('All Advertisements Migrations queued!');

    }
}
