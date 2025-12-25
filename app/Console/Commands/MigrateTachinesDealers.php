<?php

namespace App\Console\Commands;


use App\Jobs\JobMigrationDealers;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Bus;

class MigrateTachinesDealers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:dealers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate users from lbb to tachines';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        try {

            $url = 'https://lastbilbasen.dk/piranyaplatform/data/Dealer.json?api_version=3&mode=admin&depth=5&piranya_access_token=' . env('LBB_USER_API_TOKEN');

            $client = new Client();
            $res = $client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $users = json_decode($res->getBody()->getContents());
            $jobs = [];

            $offset = 0;
            $limit = 50;
            foreach (array_chunk($users->data ,$limit) as $data) {
                $jobs[] = new JobMigrationDealers($offset,count($data));
                $offset = $offset + $limit;
            }
            Bus::chain($jobs)->dispatch();

            $this->info('Migration dealers queued!');
        } catch (GuzzleException $e) {
            $this->info($e);
        }


    }
}
