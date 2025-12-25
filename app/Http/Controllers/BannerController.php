<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            $data = Banner::withTrashed()
                ->with('dealer', 'position')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->userId), function ($q) use ($request) {
                        return $q->where('user_id', $request->userId);
                    })->when(isset($request->position_id), function ($q) use ($request) {
                        return $q->where('position_id', $request->position_id);
                    })->when(isset($request->id), function ($q) use ($request) {
                        return $q->where('id', $request->id);
                    });
                })->when(isset($request->search), function ($query) use ($request) {
                    return $query->whereHas('dealer', function ($q) use ($request) {
                        $q->where('last_name', 'like', '%' . $request->search . '%')
                            ->orWhere('first_name', 'like', '%' . $request->search . '%')
                            ->orWhere('company_name', 'like', '%' . $request->search . '%');
                    });
                });

            if (isset($request->id))
                $result = $data->first();
            else
                $result = $data->paginate(isset($request->count) ? $request->count : 10);

            return $this->baseResponse(true, "Banner", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function indexBanner(Request $request)
    {
        try {

            $top = Banner::query()
                ->where('position_id', 1)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($top)) {
                $top->increment('view_count');
            }

            $leftTop = Banner::query()
                ->where('position_id', 4)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($leftTop)) {
                $leftTop->increment('view_count');
            }

            $leftBottom = Banner::where('position_id', 5)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($leftTop)) {
                $leftBottom->increment('view_count');
            }

            $rightTop = Banner::where('position_id', 6)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($rightTop)) {
                $rightTop->increment('view_count');
            }

            $rightBottom = Banner::where('position_id', 7)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($rightBottom)) {
                $rightBottom->increment('view_count');
            }

            $result = array(
                "top" => $top,
                "left_top" => $leftTop,
                "left_bottom" => $leftBottom,
                "right_top" => $rightTop,
                "right_bottom" => $rightBottom

            );

            return $this->baseResponse(true, "Banner Ads", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function saveBanner(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $name = time() . $file->getClientOriginalName();
                $filePath = 'upload/dealer/banner/' . $name;
                Storage::disk('s3')->put($filePath, file_get_contents($file));
                $path = Storage::disk('s3')->url($filePath);
            } else {
                $path = $request->bannerUrl;
            }

            $banner = Banner::withTrashed()->updateOrCreate(
                ['id' => $request->id],
                [
                    'user_id' => $request->userId,
                    'banner_url' => $path,
                    'view_count' => $request->view,
                    'name' => $request->name,
                    'limit' => $request->limit,
                    'position_id' => $request->position_id,
                    'start_date' => $request->start_date,
                    'expiry_date' => $request->end_date,
                    'clicked' => $request->clicked,
                    'banner_link' => $request->bannerLink
                ]
            );

            if($request->active == 'false'){
                $banner->delete();
            }else{
                $banner->restore();
            }


            return $this->baseResponse(true, "Successfully save banner.", $banner);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }
    public function getCenterBanner(){
        try{
            $data = Banner::where('position_id', 2)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            return $this->baseResponse(true, "Data result for banner.", $data);
        }catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }
    public function clickedBanner(Request $request){
        try{
            $data = Banner::query()
                ->where('id',$request->id)
                ->first();
            $data->increment('clicked');

            return $this->baseResponse(true, "Clicked Banner.", $data);
        }catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }
}
