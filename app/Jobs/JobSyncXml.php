<?php

namespace App\Jobs;

use App\DataSource\AdvertisementImage;
use App\DataSource\XMLFeed;
use App\Models\SalesRep;
use Illuminate\Bus\Batchable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Throwable;
use App\Models\SyncData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

use App\Models\Advertisement;
use App\Models\AdvertisementCategory;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\CategoryDetail;
use App\Models\SubCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Brand;
use App\Models\Category;

class JobSyncXml implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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

    protected $offset;
    protected $limit;
    protected $syncData;

    public function __construct($offset, $limit, $syncData)
    {
        //
        $this->offset = $offset;
        $this->limit = $limit;
        $this->syncData = $syncData;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        try{
            $xmlFeed = new XMLFeed();
            $xml_array = $xmlFeed->retrieve($this->syncData);

            $count = 1;

            foreach ($xml_array as $key => $item){

                if($key + 1 >= $this->offset && $count <= $this->limit){
                    $this->saveItem($this->syncData,$item);
                    $count ++;
                }else{
                    continue;
                }
            }

        }catch (\Exception $e){
            Log::error($e->getMessage());
            return;
        }

    }

    /**
     * Handle a job failure.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function failed(Throwable $exception)
    {
        Log::error($exception);
    }

    private function saveItem(SyncData $syncData, $item)
    {
        DB::beginTransaction();
        try {
            $categoryString = $this->getCategoryfromItem($item);
//            $categoryString = $this->getCategory($categoryString);
//            $categoryString = $this->getCategoryFinal($categoryString);

            $category = Category::withTrashed()
                ->where('alias',$categoryString)
                ->first();

            if(!isset($category)){
                $category = Category::withTrashed()
                    ->where('name',$categoryString)
                    ->first();

                //if no found tag as diverse
                if(!isset($category)){
                    $category = Category::where('name', 'Diverse')->first();
                }
            }


            $opbygningString = is_array($item['opbygning']) ? implode(',', $item['opbygning']) : $item['opbygning'];
            $opbygning = SubCategory::firstOrCreate(
                ['name' => $opbygningString],
                ['name' => $opbygningString, 'category_id' => $category->id]
            );

            $maerke = is_array($item['maerke']) ? implode(',', $item['maerke']) : $item['maerke'];
            $model = is_array($item['model']) ? implode(',', $item['model']) : $item['model'];
            $brand = Brand::firstOrCreate(
                ['name' => $maerke],
                ['name' => $maerke]
            );

            $year = is_array($item['aargang']) ? implode(',', $item['aargang']) : $item['aargang'];
            $price = is_array($item['pris']) ? implode(',', $item['pris']) : $item['pris'];

            $salesRepId = null;
            if(isset($item['saelger']["@attributes"])){
                $email = isset($item['saelger']["@attributes"]['email']) ? $item['saelger']["@attributes"]['email'] : '';
                $name = isset($item['saelger']["@attributes"]['navn']) ? $item['saelger']["@attributes"]['navn'] : '';
                $salesRep = SalesRep::updateOrCreate(
                    ['dealer_id' => $syncData->user_id, 'name' => $name, 'email'=> $email],
                    [
                        'email' => $email,
                        'name' => $name
                    ]
                );

                $salesRepId = $salesRep->id;
            }

            $advertisement = Advertisement::withTrashed()
                ->updateOrCreate(
                    [
                        'brand_id' => $brand->id,
                        'model' => is_array($item['model']) ? implode(',', $item['model']) : $item['model'],
                        'refnr' => is_array($item['refnr']) ? implode(',', $item['refnr']) : $item['refnr'],
                        'user_id' => $syncData->user_id
                    ],
                    [
                        'user_id' => $syncData->user_id,
                        'category_id' => $category->id,
                        'brand_id' => $brand->id,
                        'opbygning' => $opbygning->id,
                        'year' => $year === '' ? '1950' : $year,
                        'mileage' => is_array($item['km']) ? implode(',', $item['km']) : $item['km'],
                        'weight' => is_array($item['weight']) ? implode(',', $item['weight']) : $item['weight'],
                        'model' => $model,
                        'stelnr' => is_array($item['stelnr']) ? implode(',', $item['stelnr']) : $item['stelnr'],
                        'refnr' => is_array($item['refnr']) ? implode(',', $item['refnr']) : $item['refnr'],
                        'aksel' => is_array($item['aksel']) ? implode(',', $item['aksel']) : $item['aksel'],
                        'price' => $price === '' ? '0' : $price,
                        'date_registered' => is_array($item['regdato']) ? '1900-01-01' : date("Y-m-d", strtotime($item['regdato'])),
                        'description' => is_array($item['beskrivelseDK']) ? implode(',', $item['beskrivelseDK']) : $item['beskrivelseDK'],
                        'sales_rep_id' => $salesRepId,
                        'auto' => true
                    ]
                );

            $advertisement->slug = 'lastbil-v'.$advertisement->id;
            $advertisement->save();
            $advertisement->restore();


            AdvertisementCategory::where('advertisement_id',$advertisement->id)->delete();
            AdvertisementDetails::where('advertisement_id',$advertisement->id)->delete();
            if (isset($item["detaljer"]["kategori"])) {

                foreach ($item["detaljer"]["kategori"] as $kategori_item) {

                    $category_detail = CategoryDetail::updateOrCreate(
                        ['name' => $kategori_item["@attributes"]["navn"]],
                        ['name' => $kategori_item["@attributes"]["navn"]]
                    );

                    foreach ($kategori_item["detalje"] as $detalje) {
                        if (isset($detalje["@attributes"])) {
                            $label = $detalje["@attributes"]["navn"];
                            $value = $detalje["@attributes"]["value"];
                        } else {
                            $label = $detalje["navn"];
                            $value = $detalje["value"];
                        }

                        AdvertisementCategory::updateOrCreate(
                            ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category_detail->id],
                            ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category_detail->id]
                        );

                        AdvertisementDetails::updateOrCreate(
                            [
                                'advertisement_id' => $advertisement->id,
                                'category_detail_id' => $category_detail->id,
                                'label' => $label,
                            ],
                            [
                                'advertisement_id' => $advertisement->id,
                                'category_detail_id' => $category_detail->id,
                                'label' => $label,
                                'value' => $value
                            ]
                        );
                    }

                }
            }

            AdvertisementImages::withTrashed()->where('advertisement_id', $advertisement->id)->delete();
            if (isset($item["billeder"]["billede"])) {
                if (count($item["billeder"]["billede"]) > 1) {
                    foreach ($item["billeder"]["billede"] as $key => $image) {
                        $url = $image["@attributes"]["url"];
                        $order = $image["@attributes"]["placering"];

//                        if(!str_contains($url,"https")){
//                            $advertisementImage = new AdvertisementImage();
//                            $url = $advertisementImage->download($url,$advertisement,$key+1);
//                        }

                        $images = AdvertisementImages::withTrashed()
                            ->updateOrCreate(
                                ['image_url' => $url, 'advertisement_id' => $advertisement->id],
                                ['image_url' => $url, 'advertisement_id' => $advertisement->id, 'order' => $order]
                            );
                        $images->restore();
                    }
                } else {
                    $url = $item["billeder"]["billede"]["@attributes"]["url"];
                    $order = $item["billeder"]["billede"]["@attributes"]["placering"];

//                    if(!str_contains($url,"https")){
//                        $advertisementImage = new AdvertisementImage();
//                        $url = $advertisementImage->download($url,$advertisement,1);
//                    }

                    $images = AdvertisementImages::withTrashed()
                        ->updateOrCreate(
                            ['image_url' => $url, 'advertisement_id' => $advertisement->id],
                            ['image_url' => $url, 'advertisement_id' => $advertisement->id, 'order' => $order]
                        );
                    $images->restore();
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
        }

    }

    function getCategoryfromItem($item){
        $tachinesCat = is_array($item['tachinescategory']) ? implode(',', $item['tachinescategory']) : $item['tachinescategory'];
        $lbbCat =  is_array($item['emnetype']) ? implode(',', $item['emnetype']) : $item['emnetype'];
        if(isset($tachinesCat))
            return $tachinesCat;
        else
            return $lbbCat;
    }

    function getCategory($category)
    {

        switch (trim($category)) {
            case 'Anlegg' :
                $result = 'Entreprenør';
                break;
            case 'Forklift':
                $result = 'Trucks' ;
                break;
            case 'Semi-Trailer':
                $result = 'Anhænger';
                break;
            case 'Tractor':
                $result = 'Trækker';
                break;
            default:
                $result = $category;
                break;

        }

        return $result;
    }

    function getCategoryFinal($category)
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
}
