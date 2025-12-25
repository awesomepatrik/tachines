<?php

namespace App\Jobs;

use App\Helpers\HubspotHelper;
use App\Models\User;
use App\Models\UserInvitation;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class JobMigrationUsers implements ShouldQueue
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
        //
        try {
            $url = 'https://lastbilbasen.dk/piranyaplatform/data/User.json?ignore%5B0%5D=ExternalUser.profile&ignore%5B1%5D=notes&ignore%5B2%5D=Profile.picture_file&ignore%5B3%5D=referral_user&ignore%5B4%&ignore%5B5%5D=user_relations&include%5B0%5D=computed_icon_class&include%5B1%5D=computed_info&include%5B2%5D=computed_is_admin&include%5B3%5D=external_users&include%5B4%5D=id&include%5B5%5D=user_title&include%5B6%5D=computed_is_admin&include%5B7%5D=user_groups&include%5B8%5D=fenerum_account_code&api_version=3&depth=3&mode=admin&allow_expired=true&is_super_user=false&is_hidden=false&max_distance=5&ticks=1625138794414&piranya_access_token=' . env('LBB_USER_API_TOKEN');

            $client = new Client();
            $res = $client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);


            $users = json_decode($res->getBody()->getContents());
            $slicedArray = array_slice($users->data,$this->offset,$this->limit);

            foreach ($slicedArray as $data) {
                $lastName = null;
                $firstName = null;

                if (!isset($data->profile)) continue;

                if (is_null($data->profile->last_name)) {
                    $lastName = $data->profile->last_name;
                    $firstName = $data->profile->first_name;
                } else {
                    $lastName = $data->profile->last_name;
                    $firstName = $data->profile->first_name;
                }

                if (
                    !isset($data->profile) ||
                    trim($data->profile->email) == ''
                ) continue;


                $password = Str::random(8);
                $address = '';

                if (isset($data->user_addresses->address->address_line_1)) {
                    $address = $data->user_addresses->address->address_line_1;
                } else if (isset($data->user_addresses->address->address_line_2)) {
                    $address = $address . ' ' . $data->user_addresses->address->address_line_2;
                } else if (isset($data->user_addresses->address->zip_code)) {
                    $address = $address . ' ' . $data->user_addresses->address->zip_code;
                } else if (isset($data->user_addresses->address->city)) {
                    $address = $address . ' ' . $data->user_addresses->address->city;
                }

                if ($data->profile->primary_phone == null)
                    $phone = $data->profile->secondary_phone;
                else
                    $phone = $data->profile->primary_phone;


                DB::beginTransaction();
                try {
                    $user = User::withTrashed()
                        ->updateOrCreate(
                            ['email' => $data->profile->email],
                            [
                                'last_name' => $lastName == null ? "N/A" : $lastName,
                                'first_name' => $firstName == null ? "N/A" : $firstName,
                                'email' => $data->profile->email,
                                'company_name' => $data->profile->company,
                                'phone' => $phone,
                                'address' => $address,
                                'password' => bcrypt($password),
                                'country_id' => 1,
                                'website' => $data->profile->website,
                                'type' => 1
                            ]
                        );
                    $user->slug = Str::slug($firstName . ' ' . $lastName) . '-' . $user->id;
                    $user->save();

                    UserInvitation::firstOrCreate(
                        ['email' => $data->profile->email],
                        [
                            'user_id' => $user->id,
                            'email' => $data->profile->email,
                            'temporary_password' => $password,
                            'lbb_user_id' => $data->id
                        ]
                    );


                    //Create Contact
                    $hubSpotHelper = new HubspotHelper();
                    $searchContact = $hubSpotHelper->searchContact($user)->hubSpotResult;
                    if(count($searchContact) == 0){

                        $contact = $hubSpotHelper->createContact($user);
                        if(!$contact->status){
                            DB::rollBack();
                        }
                    }else{
                        $contact = $hubSpotHelper->updateContact($user);
                        if(!$contact->status){
                            DB::rollBack();
                        }
                    }
                    //End Contact


                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                }

            }
        }catch (GuzzleException $e){

        }



    }
}
