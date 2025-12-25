<?php

namespace App\Http\Controllers;

use App\Jobs\JobSyncXml;
use App\Models\Advertisement;
use App\Models\AdvertisementCategory;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryDetail;
use App\Models\SubCategory;
use App\Models\SyncData;
use Illuminate\Http\Request;
use GuzzleHttp\Client as GuzzleHttpClient;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleXMLElement;

class SyncDataController extends Controller
{

    public function index(Request $request)
    {
        try {
            $data = SyncData::with('dealer')
                ->distinct('user_id')
                ->when(isset($request->name), function($query) use($request){
                    return $query->whereHas('dealer', function($q) use($request){
                        $q->where('last_name' , 'LIKE', '%'. $request->name . '%')
                            ->orWhere('first_name' , 'LIKE', '%'. $request->name . '%')
                            ->orWhere('company_name' , 'LIKE', '%'. $request->name . '%');
                    });
                })
                ->paginate($request->count);

            return $this->baseResponse(true, "List of XML Feeds", $data);

        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }

    }

    public function getXMLFeedDetails(Request $request)
    {
        try{

            $data = SyncData::with('dealer','frequency')
                ->where(function($query) use($request){
                    $query->when(isset($request->userId), function ($q) use($request){
                        return $q->where('user_id', $request->userId);
                    })->when(isset($request->id), function($q) use($request){
                        return $q->where('id', $request->id);
                    });
                });

            if(isset($request->id)){
                $result = $data->first();
            }else{
                $result = $data->get();
            }

            return $this->baseResponse(true, "XML Feed Details", $result);
        }catch(\Exception $e){
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function saveXMLFeed(Request $request)
    {
        try {

            $data = SyncData::updateOrCreate(
                ['id' => $request->id],
                [
                    'user_id' => $request->userId,
                    'sync_url' => $request->source,
                    'cron_id' => $request->cronId,
                    'status' =>$request->status
                ]
            );

            return $this->baseResponse(true,"Successfully saved xml feed", $data);
        }catch (\Exception $e){
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function reProcess(Request $request){
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);

        try{
            $command = 'sync:xml';
            $params = array(
                'id' => $request->id
            );

            Artisan::call($command,$params);
            $result = array(
                'output' => Artisan::output()
            );

            return $this->baseResponse(true,"Successfully sync xml!", $result);
        }catch (\Exception $e){
            return $this->baseResponse(false,"", null, $e);
        }

    }
}

?>