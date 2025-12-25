<?php

namespace App\Console\Commands;

use App\Jobs\JobRemoveInactiveDealers;
use Illuminate\Console\Command;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Bus;

class RemoveInactiveDealers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:inactivedealers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark as inactive unecessary dealers from lbb api';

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
                $jobs[] = new JobRemoveInactiveDealers($offset,count($data));
                $offset = $offset + $limit;
            }
            Bus::chain($jobs)->dispatch();

            $this->info('Removing of inactive dealers queued!');
        } catch (GuzzleException $e) {
            $this->info($e);
        }
    }
}
