<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class JobRemoveInactiveDealers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 3600;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $retryAfter = 3600;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 1;

    /**
     * Create a new job instance.
     *
     * @return void
     */


    public $offset;

    public $limit;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($offset, $limit)
    {
        //
        $this->offset = $offset;
        $this->limit = $limit;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $client = new Client();
        try {

            $url = 'https://lastbilbasen.dk/piranyaplatform/data/Dealer.json?api_version=3&mode=admin&depth=5&piranya_access_token=' . env('LBB_USER_API_TOKEN');

            $res = $client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);


            $users = json_decode($res->getBody()->getContents());
            $slicedArray = array_slice($users->data,$this->offset,$this->limit);

            foreach ($slicedArray as $data) {
                if(isset($data->department->profile->email) && $data->number_of_paid_vehicles == null){

                    $user = User::where('email', $data->department->profile->email)->first();
                    if(isset($user)) $user->delete();
                }
            }
        } catch (GuzzleException $e) {

        }
    }
}
