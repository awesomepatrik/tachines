<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\DB;
use App\Models\SalesRep;

class SalesRepController extends Controller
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
            $count = isset($request->count) ? $request->count : 10;
            $data = SalesRep::query()
                ->select('id', 'is_standard', 'dealer_id', 'name', 'email', 'phone', 'mobile_no', 'cvr_no', 'corporation')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->id), function ($query) use ($request) {
                        return $query->where('id', $request->id);
                    })->when(isset($request->name), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->name . '%');
                    });
                })
                ->where('dealer_id', $request->user()->id)
                ->orderBy('name');


            if (isset($request->id)) {
                $data = $data->first();
            } else {
                $data = $data->paginate($count);
            }

            return $this->baseResponse(true, "List of Sales Representative", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function indexAdmin(Request $request)
    {
        try {
            $count = isset($request->count) ? $request->count : 10;
            $data = SalesRep::withTrashed()
                ->with('dealer')
                ->leftJoin('users', 'users.id', '=', 'sales_representative.dealer_id')
                ->where(function ($query) use($request){
                    return $query->where('name', 'like', '%'. $request->search . '%')
                        ->orWhere('sales_representative.email', 'like', '%'. $request->search. '%');
                })
                ->where(function ($query) use ($request) {
                    return $query->when(isset($request->id), function ($query) use ($request) {
                        return $query->where('sales_representative.id', $request->id);
                    })->when(isset($request->name), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->name . '%');
                    })->when(isset($request->email), function ($query) use ($request) {
                        return $query->where('sales_representative.email', 'like', '%' . $request->email . '%');
                    })->when(isset($request->dealer), function ($query) use ($request) {
                        return $query->where('dealer_id', $request->dealer);
                    })->when(isset($request->status), function ($query) use ($request) {
                        $query->when($request->status == 1, function ($query) use ($request) {
                            return $query->whereNull('sales_representative.deleted_at');
                        })->when($request->status == 0, function ($query) use ($request) {
                            return $query->whereNotNull('sales_representative.deleted_at');
                        });
                    });
                })
                ->orderByRaw("Case When (users.type = 2 and !isNull(users.company_name) ) Then users.company_name
                                   When (users.type = 2 and !isNull(users.first_name) ) Then users.first_name
                                   When (users.type = 2 and !isNull(users.last_name) ) Then users.last_name  
                                   When (users.type = 1 and !isNull(users.first_name)) then users.first_name
                                   When (users.type = 1 and !isNull(users.last_name)) then users.last_name 
                                   When (users.type = 3 and !isNull(users.first_name)) then users.first_name
                                   When (users.type = 3 and !isNull(users.last_name)) then users.last_name 
                                   Else users.first_name End asc"
                )
                ->orderBy('sales_representative.name');

//            dd($request->id);
            if (isset($request->id)) {
                $data = $data->first();
            } else {
                $data = $data->paginate($count);
            }

            return $this->baseResponse(true, "Sales Representative", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function indexdd(Request $request)
    {
        try {
            $data = SalesRep::select('id', 'name as value')
                ->where('dealer_id', $request->user()->id)
                ->orderBy('name')
                ->get();

            return $this->baseResponse(true, "List of Sales Representative", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            $data = SalesRep::withTrashed()
                ->updateOrCreate(
                    ['id' => $request->id],
                    [
                        'dealer_id' => isset($request->dealer_id) ? $request->dealer_id : $request->user()->id,
                        'is_standard' => $request->is_standard,
                        'name' => $request->name,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'mobile_no' => $request->mobile_no,
                        'cvr_no' => $request->cvr_no,
                        'corporation' => $request->corporation
                    ]
                );

            DB::commit();

            return $this->baseResponse(true, "Successfully saved Sales Representative", $data);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $check = SalesRep::where('id', $id)
                ->first();

            if (!$check) {
                return $this->baseResponse(false, "Record doesn't exist", null);
            }

            $data = SalesRep::find($id);
            $data->delete();

            return $this->baseResponse(true, "Sales representative removed successfully", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }
}
