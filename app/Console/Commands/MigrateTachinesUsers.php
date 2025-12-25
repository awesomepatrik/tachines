<?php

namespace App\Console\Commands;

use App\Jobs\JobMigrationUsers;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Bus;

class MigrateTachinesUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:users';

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

            $url = 'https://lastbilbasen.dk/piranyaplatform/data/User.json?ignore%5B0%5D=ExternalUser.profile&ignore%5B1%5D=notes&ignore%5B2%5D=Profile.picture_file&ignore%5B3%5D=referral_user&ignore%5B4%&ignore%5B5%5D=user_relations&include%5B0%5D=computed_icon_class&include%5B1%5D=computed_info&include%5B2%5D=computed_is_admin&include%5B3%5D=external_users&include%5B4%5D=id&include%5B5%5D=user_title&include%5B6%5D=computed_is_admin&include%5B7%5D=user_groups&include%5B8%5D=fenerum_account_code&api_version=3&depth=3&mode=admin&allow_expired=true&is_super_user=false&is_hidden=false&max_distance=5&ticks=1625138794414&piranya_access_token=' . env('LBB_USER_API_TOKEN');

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
                $jobs[] = new JobMigrationUsers($offset,count($data));
                $offset = $offset + $limit;
            }
            Bus::chain($jobs)->dispatch();

            $this->info('Migration users queued!');
        } catch (GuzzleException $e) {
            $this->info($e);
        }

    }


}
