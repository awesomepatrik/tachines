<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $dataA = array(['id' => '', 'value' => 'All']);
            $dataQ = Brand::select('id', 'name as value', 'status')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['id']);
                    })->when(isset($request->filter['name']), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->filter['name'] . '%');
                    });
                })
                ->has('advertisements', '>', 0)
                ->orderBy('name')
                ->get();

            $data = array_merge($dataA, $dataQ->toArray());

            return $this->baseResponse(true, "List of brands", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function adminBrands(Request $request)
    {
        try {
            $count = isset($request->count) ? $request->count : 10;
            $data = Brand::withTrashed()
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->id), function ($query) use ($request) {
                        return $query->where('id', $request->id);
                    })->when(isset($request->search), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->search . '%');
                    })->when(isset($request->status), function ($query) use ($request) {
                        $query->when($request->status == 1, function ($query) use ($request) {
                            return $query->whereNull('deleted_at');
                        })->when($request->status == 0, function ($query) use ($request) {
                            return $query->whereNotNull('deleted_at');
                        });
                    });
                });

           if(isset($request->id)){
               $result = $data->first();
           }else{
               $result = $data->paginate($count);
           }
            return $this->baseResponse(true, "List of brands", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function store(Request $request){

        try{
            if (!$this->checkAdmin($request)) {
                return $this->baseResponse(false, 'Invalid user type', null);
            }

            $brand = Brand::withTrashed()
                ->updateOrCreate(
                    ['id' => $request->id ],
                    [
                        'name' => $request->name,
                        'deleted_at' => $request->status ? null : now()
                    ]
                );

            return $this->baseResponse(true,"Successfully save brand!", $brand);
        }catch(\Exception $e){
            return $this->baseResponse(false, "",null, $e);
        }

    }

}
