<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Helpers\HubspotHelper;
use App\Models\Country;
use App\Models\SalesRep;
use App\Models\User;
use App\Models\UserInvitation;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JobMigrationDealers implements ShouldQueue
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
        $client = new Client();
        try {

            $url = 'https://lastbilbasen.dk/piranyaplatform/data/Dealer.json?api_version=3&mode=admin&depth=5&offset='.$this->offset. '&limit='. $this->limit.'&piranya_access_token=' . env('LBB_USER_API_TOKEN');

            $res = $client->request('GET', $url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);


            $users = json_decode($res->getBody()->getContents());
//            $slicedArray = array_slice($users->data,$this->offset,$this->limit);
            $usersData = $users->data;

            foreach ($usersData as $data) {

                $lastName = null;
                $firstName = null;

                if (!isset($data->owner_user->profile) || $data->is_enabled == false) continue;

                if (is_null($data->department->profile->last_name)) {
                    $lastName = $data->owner_user->profile->last_name;
                    $firstName = $data->owner_user->profile->first_name;
                } else {
                    $lastName = $data->department->profile->last_name;
                    $firstName = $data->department->profile->first_name;
                }

                if (
                    !isset($data->department->profile) ||
                    trim($data->department->profile->email) == ''
                ) continue;


                DB::beginTransaction();
                try {

                    $countryId = 1;
                    if (isset($data->department->address->country_object)) {
                        $countryKey = array_search("en", array_column($data->department->address->country_object->localizations, 'language'));
                        $countryName = $data->department->address->country_object->localizations[$countryKey]->title;

                        $country = Country::updateOrCreate(
                            ['name' => trim($countryName)],
                            [
                                'name' => trim($countryName),
                                'code' => $data->department->address->country_object->short_alphanumeric_code
                            ]
                        );

                        $countryId = $country->id;
                    }

                    $password = Str::random(8);
                    $address = '';

                    if (isset($data->department->address->address_line_1)) {
                        $address = $data->department->address->address_line_1;
                    } else if (isset($data->department->address->address_line_2)) {
                        $address = $address . ' ' . $data->department->address->address_line_2;
                    } else if (isset($data->department->address->zip_code)) {
                        $address = $address . ' ' . $data->department->address->zip_code;
                    } else if (isset($data->department->address->city)) {
                        $address = $address . ' ' . $data->department->address->city;
                    }

                    if ($data->department->profile->primary_phone == null)
                        $phone = $data->department->profile->secondary_phone;
                    else
                        $phone = $data->department->profile->primary_phone;

                    $photo = null;
                    if ($data->department->profile->picture_file != null)
                        $photo = $data->department->profile->picture_file->file_url;


                    $user = User::withTrashed()
                        ->updateOrCreate(
                            ['email' => $data->department->profile->email],
                            [
                                'last_name' => $lastName == null ? "N/A" : $lastName,
                                'first_name' => $firstName == null ? "N/A" : $firstName,
                                'email' => $data->department->profile->email,
                                'company_name' => $data->department->title,
                                'phone' => $phone,
                                'address' => $address,
                                'password' => bcrypt($password),
                                'country_id' => $countryId,
                                'website' => $data->department->profile->website,
                                'photo' => $photo,
                                'type' => 2
                            ]
                        );


                    $user->slug = Str::slug($data->department->title) . '-' . $user->id;
                    $user->save();

                    UserInvitation::firstOrCreate(
                        ['email' => $data->department->profile->email],
                        [
                            'user_id' => $user->id,
                            'email' => $data->department->profile->email,
                            'temporary_password' => $password,
                            'lbb_dealer_id' => $data->id
                        ]
                    );


                    //Create Contact
                    $hubSpotHelper = new HubspotHelper();

                    $searchContact = $hubSpotHelper->searchContact($user)->hubSpotResult;
                    if (count($searchContact) == 0) {
                        $contact = $hubSpotHelper->createContact($user);
                        if (!$contact->status) {
                            DB::rollBack();
                        }
                    } else {
                        $contact = $hubSpotHelper->updateContact($user);
                        if (!$contact->status) {
                            DB::rollBack();
                        }
                    }

                    //End Contact

                    if (count($data->agents) > 0) {
                        foreach ($data->agents as $agent) {
                            if (!isset($agent->profile->email)) continue;
                            SalesRep::updateOrCreate(
                                ['email' => $agent->profile->email],
                                [
                                    'email' => $agent->profile->email,
                                    'phone' => $agent->profile->primary_phone,
                                    'mobile_no' => $agent->profile->secondary_phone,
                                    'name' => $agent->profile->first_name . ' ' . $agent->profile->last_name,
                                    'lbb_agent_id' => $agent->id,
                                    'dealer_id' => $user->id
                                ]
                            );
                        }
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                }

            }

        } catch (GuzzleException $e) {
        }
    }
}
