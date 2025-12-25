<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\AdvertisementLogs;
use App\Models\Advertisement;

class AdvertisementLogsController extends Controller
{

    use AuthenticatesUsers;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $data = AdvertisementLogs::select(
                'advertisement_logs.id',
                'advertisement_logs.user_id',
                'advertisement_logs.user_ip',
                'advertisement_logs.advertisement_id',
                'advertisement_logs.advertisement_user_id',
                'advertisement_logs.created_at'
            )

                ->with('advertisements.brand', 'advertisements.user', 'advertisements.user.country', 'advertisements.category', 'advertisements.subcategory')
                ->with(['advertisements.images' => function ($query) use ($request) {
                    $query->where('order', 1);
                }])
                ->with(['advertisements' => function ($query) use ($request) {
                    $query->withTrashed();
                }])
                ->leftJoin('advertisements', 'advertisements.id', '=', 'advertisement_logs.advertisement_id')
                ->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('advertisement_logs.id', $request->filter['id']);
                    });
                })
                ->where(function ($query) use ($request) {
                    $query
                        ->where('advertisements.description', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.stelnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.refnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.aksel', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.model', 'like', '%' . $request->search . '%')
                        ->orWhere('categories.name', 'like', '%' . $request->search . '%')
                        ->orWhere('brands.name', 'like', '%' . $request->search . '%')
                        ->orWhere('subcategories.name', 'like', '%' . $request->search . '%');
                })
                ->where('advertisement_logs.user_id', $request->user()->id)
                ->where('advertisement_logs.type', 'contacted')
                ->paginate($request->count);

            return $this->baseResponse(true, "List of ads contact logs", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function index_dealer(Request $request)
    {
        try {
            $data = AdvertisementLogs::select(
                'advertisement_logs.id',
                'advertisement_logs.user_id',
                'advertisement_logs.user_ip',
                'advertisement_logs.advertisement_id',
                'advertisement_logs.advertisement_user_id',
                'advertisement_logs.created_at'
            )

                ->with('advertisements.brand', 'advertisements.user', 'advertisements.user.country', 'advertisements.category', 'advertisements.subcategory')
                ->with(['advertisements.images' => function ($query) use ($request) {
                    $query->where('order', 1);
                }])
                ->with(['advertisements' => function ($query) use ($request) {
                    $query->withTrashed();
                }])
                ->leftJoin('advertisements', 'advertisements.id', '=', 'advertisement_logs.advertisement_id')
                ->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('advertisement_logs.id', $request->filter['id']);
                    });
                })
                ->where(function ($query) use ($request) {
                    $query
                        ->where('advertisements.description', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.stelnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.refnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.aksel', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.model', 'like', '%' . $request->search . '%')
                        ->orWhere('categories.name', 'like', '%' . $request->search . '%')
                        ->orWhere('brands.name', 'like', '%' . $request->search . '%')
                        ->orWhere('subcategories.name', 'like', '%' . $request->search . '%');
                })
                ->where('advertisement_logs.advertisement_user_id', $request->user()->id)
                ->where('advertisement_logs.type', 'contacted')
                ->paginate($request->count);

            return $this->baseResponse(true, "List of ads contact logs", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'advertisement_id' => 'required'
            ]);

            $check = AdvertisementLogs::where('user_ip', $request->ip())
                ->where('user_id', $request->user()->id)
                ->where('advertisement_id', $request->get('advertisement_id'))
                ->where('type', 'contacted')
                ->first();

            if ($check) {
                return $this->baseResponse(false, "Already exists", null);
            }

            $data = new AdvertisementLogs([
                'user_id' => $request->user()->id,
                'user_ip' => $request->ip(),
                'advertisement_id' => $request->get('advertisement_id'),
                'advertisement_user_id' => $request->get('advertisement_user_id'),
                'type' => 'contacted'
            ]);
            $data->save();

            $ads = Advertisement::where('id', $request->get('advertisement_id'))->first();
            $ads->increment('contacted');

            return $this->baseResponse(true, "Saved", $ads);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id)
    {
        try {
            $check = AdvertisementLogs::where('user_id', $request->user()->id)
                ->where('id', $id)
                ->first();

            if (!$check) {
                return $this->baseResponse(false, "Record doesn't exist", null);
            }

            $data = AdvertisementLogs::find($id);
            $data->delete();

            return $this->baseResponse(true, "Deleted", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }
}
