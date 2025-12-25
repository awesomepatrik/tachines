<?php

namespace App\Jobs;

use App\Models\Advertisement;
use App\Models\AdvertisementCategory;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryDetail;
use App\Models\SalesRep;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use GuzzleHttp\Client;

class JobMigrationAdvertisement implements ShouldQueue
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

    protected $url;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($url)
    {
        //
        $this->url = $url;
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
            $client = new Client();
            $res = $client->request('GET', $this->url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            $advertisements = json_decode($res->getBody()->getContents());
            if (count($advertisements->data)) {


                foreach ($advertisements->data as $data) {
                    if ($data->status == "inactive") continue;

                    DB::beginTransaction();
                    try {
                        $categoryString = $this->getCategory($data->category->localizations[0]->name);
                        $category = Category::withTrashed()
                            ->where('name', $categoryString)
                            ->first();

                        if (!isset($category)) {
                            $diverse = Category::where('name', 'Diverse')->first();
                            $category = Category::updateOrCreate(
                                ['name' => $categoryString],
                                ['name' => $categoryString, 'parent_id' => $diverse->id]
                            );
                        }

                        $brand = null;
                        $maerke = '';
                        if ($data->brand != null) {
                            $maerke = $data->brand->name;
                            $brand = Brand::firstOrCreate(
                                ['name' => $maerke],
                                ['name' => $maerke]
                            );
                        }

                        $model = $data->model_name;
                        $year = $data->year;
                        $price = $data->price_in_dkk;
                        $listing_type = $data->is_sale == true ? 0 : 1;

                        $salesRepId = null;
                        if ($data->agent_id != null) {
                            $salesRep = SalesRep::where('lbb_agent_id', $data->agent_id)->first();
                            if (isset($salesRep)) {
                                $salesRepId = $salesRep->id;
                            }
                        }

                        $user = User::withTrashed()
                            ->whereHas('user_invitation', function (Builder $query) use ($data) {
                                $query->where('lbb_dealer_id', $data->dealer_id);
                            })->first();

                        if (!isset($user)) continue;
                        $advertisement = Advertisement::withTrashed()
                            ->updateOrCreate(
                                [
                                    'brand_id' => $brand == null ? 0 : $brand->id,
                                    'model' => $model,
                                    'stelnr' => $data->identification_number,
                                    'refnr' => $data->reference_number,
                                    'user_id' => $user->id
                                ],
                                [
                                    'user_id' => $user->id,
                                    'category_id' => $category->id,
                                    'brand_id' => $brand == null ? 0 : $brand->id,
                                    'opbygning' => 0,
                                    'year' => $year === null ? '1930' : $year,
                                    'mileage' => is_null($data->powertrain) ? null : $data->powertrain->kilometers_driven,
                                    'weight' => is_null($data->structure) ? null : $data->structure->total_weight,
                                    'model' => $model,
                                    'stelnr' => $data->identification_number,
                                    'refnr' => $data->reference_number,
                                    'aksel' => $this->getAksel($data->axle_shorthand),
                                    'price' => $price === null ? '0' : $price,
                                    'date_registered' => $data->registration_date,
                                    'description' => $data->description,
                                    'sales_rep_id' => $salesRepId,
                                    'ad_type' => $listing_type,
                                    'auto' => count($data->vehicle_integrations) > 0 ? true : false,
                                ]
                            );
                        $advertisement->slug = 'lastbil-v'.$advertisement->id;
                        $advertisement->restore();

                        $technicalCategories = [
                            "structure",
                            "powertrain",
                            "cabin",
                            "cargo_hold",
                            "hoist",
                            "lift",
                            "crane",
                            "equipment_control"
                        ];

                        //Technical Information
                        foreach ($technicalCategories as $item) {
                            if ($data->{$item} != null) {
                                $category_detail = CategoryDetail::updateOrCreate(
                                    ['name' => $item],
                                    ['name' => $item]
                                );
                                foreach ($data->{$item} as $key => $value) {
                                    AdvertisementCategory::updateOrCreate(
                                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category_detail->id],
                                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category_detail->id]
                                    );

                                    if ($key == 'id' || $key == 'is_deleted') continue;
                                    AdvertisementDetails::updateOrCreate(
                                        [
                                            'advertisement_id' => $advertisement->id,
                                            'category_detail_id' => $category_detail->id,
                                            'label' => $key,
                                        ],
                                        [
                                            'advertisement_id' => $advertisement->id,
                                            'category_detail_id' => $category_detail->id,
                                            'label' => $key,
                                            'value' => $value
                                        ]
                                    );
                                }
                            }
                        }
                        //End Technical Information

                        //Images
                        foreach ($data->images as $key => $image) {
                            AdvertisementImages::updateOrCreate(
                                ['image_url' => $image->file->file_url, 'advertisement_id' => $advertisement->id],
                                ['image_url' => $image->file->file_url, 'advertisement_id' => $advertisement->id, 'order' => $key + 1]
                            );
                        }
                        //End Images

                        DB::commit();
                    } catch (\Exception $e) {

                        Log::error($e);
                        DB::rollBack();
                    }
                }

            }


        } catch (GuzzleException $e) {
            Log::error($e);
        }


    }

    /**
     * Handle a job failure.
     *
     * @param  \Exception $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::error($exception);
    }

    function getCategory($category)
    {

        switch (trim($category)) {
            case 'Landbrug':
                $result = 'Agriculture';
                break;
            case 'Entreprenør':
                $result = 'Construction';
                break;
            case 'Kran':
                $result = 'Cranes';
                break;
            case 'Trucks':
                $result = 'Forklifts';
                break;
            case 'Bus' :
                $result = 'Bus';
                break;
            case 'Lastbil':
                $result = 'Trucks';
                break;
            case 'Trækker':
                $result = 'Tractor Units';
                break;
            case 'Anhænger':
                $result = 'Trailers';
                break;
            case 'Varebil':
                $result = 'Vans';
                break;
            case 'Trailer':
                $result = 'Semi-trailers';
                break;
            case 'Skovbrug':
                $result = 'Forestry Equipment';
                break;
            default:
                $result = $category;
                break;
        }

        return $result;
    }

    function getType($type)
    {
        if ($type == 'sale') {
            return 0;
        } else {
            return 1;
        }
    }

    function getAksel($aksel)
    {
        if (isset($aksel)) {
            if ($aksel->number_of_steered_wheels > 0) {
                return $aksel->number_of_driven_wheels . ' X ' . $aksel->number_of_wheels . ' / ' . $aksel->number_of_steered_wheels;
            } else {
                return $aksel->number_of_driven_wheels . ' X ' . $aksel->number_of_wheels;
            }

        } else {
            return null;
        }
    }
}
