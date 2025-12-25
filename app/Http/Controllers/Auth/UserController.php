<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\HubspotHelper;
use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\SalesRep;
use App\Models\SyncData;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Get authenticated user.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function current(Request $request)
    {
        return response()->json(User::with('user_type', 'country.currency')->where('id', $request->user()->id)->first());
    }

    public function getUsers(Request $request)
    {
        try {

            $data = User::with('country.currency', 'user_type', 'sales_representatives')
                ->withTrashed()
                ->when(isset($request->type), function ($query) use ($request) {
                    return $query->where('type', $request->type);
                })->when(isset($request->id), function ($q) use ($request) {
                    return $q->where('id', $request->id);
                })->when(isset($request->slug), function ($q) use ($request) {
                    return $q->where('slug', $request->slug);
                })->when(($request->type == 2), function (Builder $q) use ($request) {
                    //get only dealers who have only advertisements
                    return $q->has('advertisements', '>', 0);
                })->where(function ($query) use ($request) {
                    $query->when(isset($request->name), function ($q) use ($request) {
                        return $q->where('last_name', 'like', '%' . $request->name . '%')
                            ->orWhere('first_name', 'like', '%' . $request->name . '%')
                            ->orWhere('company_name', 'like', '%' . $request->name . '%');
                    });
                })
                ->orderBy('type', 'desc')
                ->orderBy(DB::raw('ISNULL(company_name), company_name'), 'asc')
                ->orderBy('first_name', 'asc')
                ->orderBy('last_name', 'asc');

            if (isset($request->id) || isset($request->slug))
                $result = $data->first();
            else
                $result = $data->paginate(isset($request->count) ? $request->count : 10);

            return $this->baseResponse(true, "List of users", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function getUsersAdmin(Request $request)
    {
        try {
            $data = User::withTrashed()
                ->with('xml', 'banners')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->search), function ($q) use ($request) {
                        return $q->where('last_name', 'like', '%' . $request->search . '%')
                            ->orWhere('first_name', 'like', '%' . $request->search . '%')
                            ->orWhere('company_name', 'like', '%' . $request->search . '%')
                            ->orWhere('email', 'like', '%' . $request->search . '%')
                            ->orWhere('address', 'like', '%' . $request->search . '%');
                    });
                })->where(function ($query) use ($request) {
                    $query->when(isset($request->name), function ($q) use ($request) {
                        return $q->where('last_name', 'like', '%' . $request->name . '%')
                            ->orWhere('first_name', 'like', '%' . $request->name . '%')
                            ->orWhere('company_name', 'like', '%' . $request->name . '%');
                    });

                })
                ->when(isset($request->type), function ($query) use ($request) {
                    return $query->where('type', 2);
                })
                ->when(isset($request->email), function ($query) use ($request) {
                    return $query->where('email', 'like', '%' . $request->email . '%');
                })
                ->when(isset($request->status), function ($query) use ($request) {
                    $query->when($request->status == 1, function ($query) use ($request) {
                        return $query->whereNull('deleted_at');
                    })->when($request->status == 0, function ($query) use ($request) {
                        return $query->whereNotNull('deleted_at');
                    });
                })
                ->orderByRaw("Case When (type = 2 and !isNull(company_name) ) Then company_name
                                   When (type = 2 and !isNull(first_name) ) Then first_name
                                   When (type = 2 and !isNull(last_name) ) Then last_name  
                                   When (type = 1 and !isNull(first_name)) then first_name
                                   When (type = 1 and !isNull(last_name)) then last_name 
                                   When (type = 3 and !isNull(first_name)) then first_name
                                   When (type = 3 and !isNull(last_name)) then last_name 
                                   Else first_name End asc"
                )
                ->orderBy(isset($request->sortValue) ? $request->sortValue: 'created_at', isset($request->sortOrder) ? $request->sortOrder : 'asc')
                ->paginate(isset($request->count) ? $request->count : 10);

            return $this->baseResponse(true, "List of users", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function getDealers(Request $request)
    {
        try {

            $data = User::withoutTrashed()
                ->with('country.currency', 'xml', 'banners', 'user_type', 'sales_representatives')
                ->has('advertisements', '>' , 0)
                ->where('type', 2)
                ->orderBy(DB::raw('ISNULL(company_name), company_name'), 'asc')
                ->paginate(isset($request->count) ? $request->count : 10);


            return $this->baseResponse(true, "List of dealers", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function getDealerList(Request $request)
    {
        try {

            $data = User::withTrashed()
                ->select('id', 'company_name as value')
                ->where('type', 2)
                ->orderBy(DB::raw('ISNULL(company_name), company_name'), 'asc')
                ->get();


            return $this->baseResponse(true, "List of dealers", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function getAdminDashboard()
    {
        try {
            $userCount = User::all()->count();
            $salesReprestativeCount = SalesRep::all()->count();
            $advertisementCount = Advertisement::withTrashed()
                ->where('auto', 1)
                ->orWhere(function ($query) {
                    $query->where('paid', 1)
                        ->whereHas('payment', function ($q) {
                            $q->where('expired', 0);
                        });
                })->count();
            $xmlCount = SyncData::all()->count();

            $xmlFeeds = SyncData::with('dealer')
                ->orderBy('updated_at', 'desc')
                ->limit(5)
                ->get();


            $result = array(
                "user" => $userCount,
                "salesRepCount" => $salesReprestativeCount,
                "advertisement" => $advertisementCount,
                "xml" => $xmlCount,
                "xmlFeeds" => $xmlFeeds
            );

            return $this->baseResponse(true, "Admin Dashboard", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }

    }

    public function update(Request $request)
    {

        DB::beginTransaction();
        try {

            //Initiate create user
            event(new Registered($user = $this->updateUser($request)));

            $createdUser = User::with('user_type', 'country.currency')->where('id', $user->id)->first();
            $hubSpotHelper = new HubspotHelper();


            //Update HubSpot Contact
            $contact = $hubSpotHelper->updateContact($createdUser);
            if ($contact->status) {
                DB::commit();
                return $this->baseResponse(true, "Sucessfully Updated User", $createdUser);
            } else {

                DB::rollBack();
                return $this->baseResponse(false, "Error in HubSpot Contact Update!", null, $contact->hubSpotResult);
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->baseResponse(false, "", null, $exception);
        }
    }

    protected function updateUser(Request $request)
    {

        try {
//            $user = User::where(function($query) use($request){
//                    $query->when(isset($request->id), function($q) use($request){
//                        return $q->where('id', $request->id);
//                    })->when(isset($request->slug), function($q) use($request){
//                        return $q->where('slug', $request->slug);
//                    });
//                })->first();
//
//            $user->last_name = $request->lastName;
//            $user->first_name = $request->firstName;
//            $user->company_name = $request->companyName;
//            $user->email = $request->email;
//            $user->phone = $request->phone;
//            $user->address = $request->address;
//            $user->country_id = $request->country_id;
//            $user->type = $request->type;
//            $user->website = $request->website;
//            $user->photo = $request->photo;
//
//            if($request->status){
//                $user->deleted_at = null;
//            }else{
//                $user->delete();
//            }
//
//            $user->slug = Str::slug($request->firstName . ' '. $request->lastName). '-'. $user->id;
//            $user->save();

            if (isset($request->id) && !isset($request->slug)) {
                $filter = ['id' => $request->id];
            } else if (isset($request->slug) && !isset($request->id)) {
                $filter = ['slug' => $request->slug];
            } else if (isset($request->slug) && isset($request->id)) {
                $filter = ['id' => $request->id, 'slug' => $request->slug];
            }
            $user = User::withTrashed()
                ->updateOrCreate(
                    $filter,
                    [
                        'last_name' => $request->lastName,
                        'first_name' => $request->firstName,
                        'company_name' => $request->companyName,
                        'email' => $request->email,
                        'phone' => $request->phone_code .' '. $request->phone,
                        'address' => $request->address,
                        'country_id' => $request->country_id,
                        'type' => $request->type,
                        'website' => $request->website,
                        'photo' => $request->photo,
                        'deleted_at' => $request->status ? null : now()
                    ]
                );

            return $user->first();
        } catch (\Exception $e) {
            echo 'error: ' . $e;
        }

    }
}
