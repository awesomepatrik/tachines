<?php

namespace App\Http\Controllers;

use App\Helpers\HubspotHelper;
use App\Models\AdvertisementCategory;
use App\Models\AdvertisementDetails;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryDetail;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Message;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Advertisement;
use Illuminate\Support\Facades\DB;
use App\Models\Favorite;
use Illuminate\Support\Str;
use App\Models\AdvertisementLogs;

class AdvertisementController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $ads = $this->searchFilter($request)
                ->select(
                    'id',
                    'category_id',
                    'brand_id',
                    'opbygning',
                    'currency_id',
                    'year',
                    'mileage',
                    'weight',
                    'model',
                    'stelnr',
                    'refnr',
                    'aksel',
                    'price',
                    'description',
                    'user_id',
                    'slug',
                    'deleted_at',
                    'location',
                    'condition',
                    'ad_type',
                    'sales_rep_id',
                    DB::raw('IF(advertisements.boosted=2, 0, 1) as boost'),
                    'boostentry'
                )->paginate($request->filter['count']);


            //banner 2
            $data = Banner::where('position_id', 2)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($data)) {
                $data->increment('view_count');
                $custom = collect(['banner' => $data]);
                $result = $custom->merge($ads);
            } else {
                $result = $ads;
            }

            //end banner


            //banner 3
            $bottom = Banner::where('position_id', 3)
                ->where(function ($query) {
                    $query->where('start_date', '<=', date('Y-m-d'))
                        ->where('expiry_date', '>=', date('Y-m-d'));
                })
                ->whereRaw('banners.limit > banners.view_count')
                ->inRandomOrder()
                ->first();

            if (isset($bottom)) {
                $bottom->increment('view_count');
                $custom = collect(['banner_bottom' => $bottom]);
                $result = $custom->merge($result);
            }
            //end banner

            //category hiearchhy
            $categories = [];
            $category_id = $request->filter["search-input"]["category_id"];
            if(isset($category_id)){
                do {
                    $proceed = true;

                    $category = Category::where('id', $category_id)->first();
                    if ($category->parent_id == null) {
                        $categories[] = $category;
                        $proceed = false;
                    } else {
                        $categories[] = $category;
                        $category_id = $category->parent_id;
                    }
                } while ($proceed);
            }
            $reversedCategories = array_reverse($categories);
            $custom = collect(['categories' => $reversedCategories]);
            $result = $custom->merge($result);


            $adsForPlucking = $this->searchFilter($request, true)->select('category_id', DB::raw('IF(advertisements.boosted=2, 0, 1) as boost'));

            //category counter
            $categoryIds = $adsForPlucking->pluck('category_id')->toArray();
            $categoryCounts = array_count_values($categoryIds);
            $subcategoriesResult = [];
            foreach ($reversedCategories as $key => $item){
                $subcategories = [];
                $subcategories[] =  array(
                    "id" => $item->id,
                    "name" => "All",
                    "value" => "All"
                );

                $subcategory = Category::where('parent_id', $item->id)
                    ->orderBy('name','asc')
                    ->get();

                foreach ($subcategory as $subcategoryItem){
                    if(isset( $categoryCounts[$subcategoryItem->id])){
                        $subcategories[] = array(
                            "id" => $subcategoryItem->id,
                            "name" => $subcategoryItem->name,
                            "value" => $subcategoryItem->name. ' ('. $categoryCounts[$subcategoryItem->id]. ')'
                        );
                    }else{
                        $subcategories[] = array(
                            "id" => $subcategoryItem->id,
                            "name" => $subcategoryItem->name,
                            "value" => $subcategoryItem->name. ' (0)'
                        );
                    }

                }
                $itemNo = $key + 1;
                $subcategoriesResult["categories". $itemNo ] = $subcategories;

            }
            $custom = collect(['subcategories' => $subcategoriesResult]);
            $result = $custom->merge($result);
            //category counter


            //plucking for brand and structure
            $adsForPlucking = $this->searchFilter($request)->select('brand_id','opbygning', DB::raw('IF(advertisements.boosted=2, 0, 1) as boost'));

            //brands
            $brandIds = $adsForPlucking->pluck('brand_id')->toArray();
            $brandCounts = array_count_values($brandIds);

            $brands = Brand::select('id', 'name', 'status')
                ->whereIn('id', $brandIds)
                ->orderBy('name', 'asc')
                ->get();

            $dataA = array(['id' => '', 'value' => 'All', 'name' => 'All']);
            foreach ($brands as $brand) {
                $brand->value = $brand->name . ' (' . $brandCounts[$brand->id] . ')';
            }
            $brandsResult = array_merge($dataA, $brands->toArray());
            $custom = collect(['brands' => $brandsResult]);
            $result = $custom->merge($result);
            //end brands

            //countries and currencies
            $countries = Country::query()
                ->select('id', 'name as value')
                ->orderBy('name')
                ->get();

            $currencies = Currency::query()
                ->select('id','code as value', 'name')
                ->get();

            $custom = collect(['countries' => $countries, 'currencies' => $currencies]);
            $result = $custom->merge($result);
            //end countries and currencies

            //structure
//            $structureIds = $adsForPlucking->pluck('opbygning')->toArray();
//            $structureCounts = array_count_values($structureIds);
//
//            $structures = SubCategory::select('id', 'name', 'status')
//                ->whereIn('id', $structureIds)
//                ->orderBy('name', 'asc')
//                ->get();
//
//            $dataA = array(['id' => '', 'value' => 'All', 'name' => 'All']);
//            foreach ($structures as $structure) {
//                $structure->value = $structure->name . ' (' . $structureCounts[$structure->id] . ')';
//            }
//            $structureResult = array_merge($dataA, $structures->toArray());
//            $custom = collect(['opbygning' => $structureResult]);
//            $result = $custom->merge($result);
            //end structure


            return $this->baseResponse(true, "Advertisement List", $result);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, $exception->getMessage(), null, $exception);
        }
    }

    private function searchFilter(Request $request, $isParentCategory = false)
    {
        try {
            if (isset($request->filter["currency"])) {
                currency()->setUserCurrency($request->filter["currency"]);
            }

            $categoryIds = null;
//            if(!isset($request->filter['search'])){
                if($isParentCategory){
                    $category = Category::where('id',$request->filter["search-input"]["parent_id"])->first();
                    if(isset($category)){
                        $categoryIds = $category->getAllChildren()->pluck('id')->toArray();
                    }

                }else{
                    $category = Category::where('id',$request->filter["search-input"]["category_id"])->first();
                    if(isset($category)){
                        $categoryIds = $category->getAllChildren()->pluck('id')->toArray();
                    }
                }
//            }

            $parent = false;
            if (isset($request->filter["search-input"]["parent"]))
                $parent = $request->filter["search-input"]["parent"];

            $userID = null;
            if (isset($request->filter["userID"]))
                $userID = $request->filter["userID"];

            $ads = Advertisement::with(
                'brand',
                'user.country',
                'category',
                'subcategory',
                'sales_rep'
            )
                ->where(function ($q) use ($request, $parent, $userID, $categoryIds) {

// for payment purpose might been used in the future do not delete

                    $q->where(function ($query) use ($request, $userID) {
                        $query
                            ->whereHas('payment', function (Builder $q) {
                                $q->where('payments.expired', 0);
                            })
                            ->where('advertisements.paid', 1)
                            ->orWhere('advertisements.auto', 1);
                    })->when(isset($request->filter['search']), function ($filterQuery) use ($request,$categoryIds) {
                        $filterQuery
                            ->where(function ($query) use ($request) {
                                $query
                                    ->whereHas('user', function (Builder $q) use ($request) {
                                        $q->where('company_name', 'like', '%' . $request->filter['search'] . '%')
                                            ->orWhere('last_name', 'like', '%' . $request->filter['search'] . '%')
                                            ->orWhere('first_name', 'like', '%' . $request->filter['search'] . '%');
                                    })
                                    ->orWhereHas('user.country', function (Builder $q) use ($request) {
                                        $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                    })
                                    ->orWhereHas('category', function (Builder $q) use ($request) {
                                        $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                    })
                                    ->orWhereHas('brand', function (Builder $q) use ($request) {
                                        $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                    })
                                    ->orWhereHas('subcategory', function (Builder $q) use ($request) {
                                        $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                    })
                                    ->orWhere('description', 'like', '%' . $request->filter['search'] . '%')
                                    ->orWhere('stelnr', 'like', '%' . $request->filter['search'] . '%')
                                    ->orWhere('refnr', 'like', '%' . $request->filter['search'] . '%')
                                    ->orWhere('aksel', 'like', '%' . $request->filter['search'] . '%')
                                    ->orWhere('model', 'like', '%' . $request->filter['search'] . '%');
                            });
                    })->where(function ($query) use ($request, $parent, $categoryIds) {
                        $query
//                            ->when((isset($request->filter["search-input"]["category_id"]) && !$parent), function ($query) use ($request) {
//                                return $query->where('advertisements.category_id', $request->filter["search-input"]["category_id"]);
//                            })
//                            ->when((isset($request->filter["search-input"]["category_id"]) && $parent), function ($query) use ($request) {
//                                return $query->whereHas('category', function (Builder $q) use ($request) {
//                                    $q->where('parent_id', $request->filter["search-input"]["parent_id"]);
//                                })->orWhere('advertisements.category_id', $request->filter["search-input"]["parent_id"]);
//
//                            });

                        ->when(isset($request->filter["search-input"]["category_id"]), function($query) use($categoryIds, $request){
                                $query
                                    ->where('advertisements.category_id', $request->filter["search-input"]["category_id"])
                                    ->orWhereIn('category_id', $categoryIds);

                            });
                    })->where(function ($query) use ($request, $parent) {
                        $query
                            ->when(isset($request->filter["search-input"]["country_id"]), function ($query) use ($request) {
                                return $query->whereHas('user.country', function (Builder $q) use ($request) {
                                    $q->where('id', $request->filter["search-input"]["country_id"]);
                                });
                            })
                            ->when(isset($request->filter["slug"]), function ($query) use ($request) {
                                return $query->whereHas('user', function (Builder $q) use ($request) {
                                    $q->where('slug', $request->filter["slug"]);
                                });
                            })
                            ->when(isset($request->filter["search-input"]["year_from"], $request->filter["search-input"]["year_to"]), function ($query) use ($request) {
                                return $query->whereBetween('advertisements.year', [(integer)$request->filter["search-input"]["year_from"] <= 1930 ? 0 : (integer)$request->filter["search-input"]["year_from"], (integer)$request->filter["search-input"]["year_to"]]);
                            })
                            ->when(isset($request->filter["search-input"]["brand_id"]), function ($query) use ($request) {
                                return $query->where('advertisements.brand_id', $request->filter["search-input"]["brand_id"]);
                            })
                            ->when(isset($request->filter["search-input"]["structure"]), function ($query) use ($request) {
                                return $query->where('advertisements.opbygning', $request->filter["search-input"]["structure"]);
                            })
                            ->when(($request->filter["search-input"]["mileage_from"] > 0 || $request->filter["search-input"]["mileage"] > 0), function ($query) use ($request) {
                                return $query->whereBetween('advertisements.mileage', [(integer)$request->filter["search-input"]["mileage_from"], (integer)$request->filter["search-input"]["mileage"]]);
                            })
                            ->when(($request->filter["search-input"]["price_from"] > 0 || $request->filter["search-input"]["price_to"] > 0), function ($query) use ($request) {
                                return $query->whereBetween('advertisements.price', [$request->filter["search-input"]["price_from"] === "0" ? 0 : (integer)$request->filter["search-input"]["price_from"], (integer)$request->filter["search-input"]["price_to"] === "0" ? 999999999999999 : $request->filter["search-input"]["price_to"]]);
                            })
                            ->when(isset($request->filter["search-input"]["advert_type"]), function ($query) use ($request) {
                                return $query->where('advertisements.ad_type', $request->filter["search-input"]["advert_type"]);
                            });
                    });
                })
                ->orderBy('boost', 'asc')
                ->orderBy('boostentry', 'asc')
                ->orderBy('advertisements.id', 'desc');


            return $ads;
        } catch (\Exception $e) {
        }
    }

    private function searchFilterCategory($categoryId, Request $request)
    {
        try {
            if (isset($request->filter["currency"])) {
                currency()->setUserCurrency($request->filter["currency"]);
            }

            $category = Category::where('id',$categoryId)->first();
            $categoryIds = $category->getAllChildren()->pluck('id')->toArray();

            $parent = false;
            if (isset($request->filter["search-input"]["parent"]))
                $parent = $request->filter["search-input"]["parent"];

            $userID = null;
            if (isset($request->filter["userID"]))
                $userID = $request->filter["userID"];

            $ads = Advertisement::withoutTrashed()->where(function ($q) use ($request, $parent, $userID, $categoryId,$categoryIds) {
                $q->where(function ($query) use ($request, $userID) {
                    $query
                        ->whereHas('payment', function (Builder $q) {
                            $q->where('payments.expired', 0);
                        })
                        ->where('advertisements.paid', 1)
                        ->orWhere('advertisements.auto', 1);
                })->when(isset($request->filter['search']), function ($filterQuery) use ($request, $categoryId, $categoryIds) {
                    $filterQuery
                        ->where(function ($query) use ($request, $categoryId, $categoryIds) {
                            $query
                                ->whereHas('user', function (Builder $q) use ($request) {
                                    $q->where('company_name', 'like', '%' . $request->filter['search'] . '%')
                                        ->orWhere('last_name', 'like', '%' . $request->filter['search'] . '%')
                                        ->orWhere('first_name', 'like', '%' . $request->filter['search'] . '%');
                                })
                                ->orWhereHas('user.country', function (Builder $q) use ($request) {
                                    $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                })
                                ->orWhereHas('category', function (Builder $q) use ($request) {
                                    $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                })
                                ->orWhereHas('brand', function (Builder $q) use ($request) {
                                    $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                })
                                ->orWhereHas('subcategory', function (Builder $q) use ($request) {
                                    $q->where('name', 'like', '%' . $request->filter['search'] . '%');
                                })
                                ->orWhere('description', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('stelnr', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('refnr', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('aksel', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('model', 'like', '%' . $request->filter['search'] . '%');
                        });
                })->where(function ($query) use ($request, $categoryId, $categoryIds) {
                    $query
                        ->when((isset($categoryId)), function ($query) use ($request, $categoryId, $categoryIds) {
                            return $query->whereIn('category_id', $categoryIds)
                                ->orWhere('advertisements.category_id', $categoryId);
                        });

                })->where(function ($query) use ($request, $parent) {
                    $query
                        ->when(isset($request->filter["search-input"]["country_id"]), function ($query) use ($request) {
                            return $query->whereHas('user.country', function (Builder $q) use ($request) {
                                $q->where('id', $request->filter["search-input"]["country_id"]);
                            });
                        })
                        ->when(isset($request->filter["slug"]), function ($query) use ($request) {
                            return $query->whereHas('user', function (Builder $q) use ($request) {
                                $q->where('slug', $request->filter["slug"]);
                            });
                        })
                        ->when(isset($request->filter["search-input"]["year_from"], $request->filter["search-input"]["year_to"]), function ($query) use ($request) {
                            return $query->whereBetween('advertisements.year', [(integer)$request->filter["search-input"]["year_from"] <= 1930 ? 0 : (integer)$request->filter["search-input"]["year_from"], (integer)$request->filter["search-input"]["year_to"]]);
                        })
                        ->when(isset($request->filter["search-input"]["brand_id"]), function ($query) use ($request) {
                            return $query->where('advertisements.brand_id', $request->filter["search-input"]["brand_id"]);
                        })
                        ->when(isset($request->filter["search-input"]["structure"]), function ($query) use ($request) {
                            return $query->where('advertisements.opbygning', $request->filter["search-input"]["structure"]);
                        })
                        ->when(($request->filter["search-input"]["mileage_from"] > 0 || $request->filter["search-input"]["mileage"] > 0), function ($query) use ($request) {
                            return $query->whereBetween('advertisements.mileage', [(integer)$request->filter["search-input"]["mileage_from"], (integer)$request->filter["search-input"]["mileage"]]);
                        })
                        ->when(($request->filter["search-input"]["price_from"] > 0 || $request->filter["search-input"]["price_to"] > 0), function ($query) use ($request) {
                            return $query->whereBetween('advertisements.price', [$request->filter["search-input"]["price_from"] === "0" ? 0 : (integer)$request->filter["search-input"]["price_from"], (integer)$request->filter["search-input"]["price_to"] === "0" ? 999999999999999 : $request->filter["search-input"]["price_to"]]);
                        })
                        ->when(isset($request->filter["search-input"]["advert_type"]), function ($query) use ($request) {
                            return $query->where('advertisements.ad_type', $request->filter["search-input"]["advert_type"]);
                        });
                });
            });


            return $ads;
        } catch (\Exception $e) {
        }
    }

    public function categoryCount(Request $request)
    {
        try {

            $categories = Category::select('id', 'id as category_id', 'parent_id', 'name', 'name as value', 'image', 'order')
                ->whereNull('parent_id')
                ->orderBy(DB::raw('ISNULL(categories.order), categories.order'), 'asc')
                ->get();

            if($request->filter){
                foreach ($categories as $category) {

                    //plucking categories
                    $adsForPlucking = $this->searchFilterCategory($category->id,$request)->select('category_id', DB::raw('IF(advertisements.boosted=2, 0, 1) as boost'));

                    $categoryIds = $adsForPlucking->pluck('category_id')->toArray();
                    $categorySum = array_sum(array_count_values($categoryIds));

                    $category->total_advertisements = $categorySum;
                }
            }


            //category hiearchhy
            if($request->category_id){
                $category_id = $request->category_id;
                $categoryhierarchy = [];
                do {
                    $proceed = true;

                    $category = Category::where('id', $category_id)->first();
                    if ($category->parent_id == null) {
                        $categoryhierarchy[] = $category;
                        $proceed = false;
                    } else {
                        $categoryhierarchy[] = $category;
                        $category_id = $category->parent_id;
                    }
                } while ($proceed);
                $reversedCategories = array_reverse($categoryhierarchy);
                //end category hierarchy

                //category counter
                $subcategoriesResult = [];
                foreach ($reversedCategories as $key => $item){
                    $subcategories = [];
                    $subcategories[] =  array(
                        "id" => $item->id,
                        "name" => "All",
                        "value" => "All"
                    );

                    $subcategory = Category::where('parent_id', $item->id)
                        ->orderBy('name','asc')
                        ->get();

                    foreach ($subcategory as $subcategoryItem){
                        if(isset( $categoryCounts[$subcategoryItem->id])){
                            $subcategories[] = array(
                                "id" => $subcategoryItem->id,
                                "name" => $subcategoryItem->name,
                                "value" => $subcategoryItem->name,
                            );
                        }else{
                            $subcategories[] = array(
                                "id" => $subcategoryItem->id,
                                "name" => $subcategoryItem->name,
                                "value" => $subcategoryItem->name,
                            );
                        }

                    }
                    $itemNo = $key + 1;
                    $subcategoriesResult["categories". $itemNo ] = $subcategories;

                }
                $data = array(
                    "categories" => $categories,
                    "hierarchy" => $reversedCategories,
                    "subcategories" => $subcategoriesResult
                );
            }
            else{
                $data = array(
                    "categories" => $categories
                );
            }
            return $this->baseResponse(true, "Category Count", $data);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, $exception->getMessage(), null, $exception);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            if ($this->checkAdmin($request) && isset($request->user_id) != '') {
                $id = $request->user_id;
            } else if (!$this->checkAdmin($request) && isset($request->user_id) != '') {
                return $this->baseResponse(false, 'Invalid user type', null);
            } else {
                $id = $request->user()->id;
            }

            $brand = Brand::updateOrCreate(
                ['name' => $request->brand],
                ['name' => $request->brand]
            );

            $fields = array(
                'category_id' => $request->category_id,
                'brand_id' => $brand->id,
                'currency_id' => $request->currency_id,
                'opbygning' => $request->opbygning,
                'year' => $request->year,
                'mileage' => $request->mileage,
                'weight' => $request->weight,
                'model' => $request->model,
                'stelnr' => $request->stelnr,
                'refnr' => $request->refnr,
                'aksel' => $request->aksel,
                'price' => isset($request->price) ? $request->price : 0,
                'date_registered' => $request->date_registered,
                'description' => $request->description,
                'paid' => $request->paid,
                'video_url' => $request->video_url,
                'condition' => $request->condition,
                'location' => $request->location,
                'ad_type' => $request->ad_type,
                'sales_rep_id' => $request->sales_rep_id
            );

            if (isset($request->status)) {
                $fields['deleted_at'] = $request->status ? null : now();
            }

            if (isset($request->id) == '') {
                $fields['user_id'] = $id;
            }

            $advertisement = Advertisement::withTrashed()
                ->updateOrCreate(
                    ['id' => $request->id],
                    $fields
                );
            $advertisement->slug = Str::slug($request->brand . ' ' . $request->model) . '-' . $advertisement->id;
            $advertisement->save();

            foreach ($request->details as $detail) {
                $category = CategoryDetail::updateOrCreate(
                    ['name' => $detail["category"]],
                    ['name' => $detail["category"]]
                );


                foreach ($detail["ad_details"] as $ad_detail) {
                    AdvertisementCategory::withTrashed()->updateOrCreate(
                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category->id],
                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category->id]
                    );

                    AdvertisementDetails::withTrashed()->updateOrCreate(
                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category->id, 'label' => $ad_detail["label"]],
                        ['advertisement_id' => $advertisement->id, 'category_detail_id' => $category->id, 'label' => $ad_detail["label"], 'value' => $ad_detail["value"]]
                    );
                }
            }

            DB::commit();

            //Create Contact
            $hubSpotHelper = new HubspotHelper();
            $searchContact = $hubSpotHelper->searchContact($request->user())->hubSpotResult;
            if (count($searchContact) == 0) {
                $contact = $hubSpotHelper->createContact($request->user());
                if (!$contact->status) {
                    return $this->baseResponse(false, $contact->hubSpotResult, null);
                }
            } else {
                $contact = $hubSpotHelper->updateContact($request->user());
                if (!$contact->status) {
                    return $this->baseResponse(false, $contact->hubSpotResult, null);
                }
            }
            //End Update Contact

            return $this->baseResponse(true, "Advertisement Entry", $advertisement);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function boost(Request $request)
    {
        DB::beginTransaction();
        try {

            $check = Advertisement::where('id', $request->advertisement_id)
                ->first();

            $advertisement = Advertisement::updateOrCreate(
                ['id' => $request->advertisement_id],
                ['boosted' => $check->boosted != 0 ? $check->boosted : 1]
            );
            $advertisement->save();

            DB::commit();

            return $this->baseResponse(true, "Boost Entry", $advertisement);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return Response
     */
    public function show(Request $request)
    {
        try {

            if (isset($request->currency)) {
                currency()->setUserCurrency($request->currency);
            }

            $ads = Advertisement::withTrashed()
                ->select(
                    'advertisements.id',
                    'advertisements.category_id',
                    'advertisements.brand_id',
                    'advertisements.opbygning',
                    'advertisements.currency_id',
                    'advertisements.year',
                    'advertisements.mileage',
                    'advertisements.date_registered',
                    'advertisements.weight',
                    'advertisements.model',
                    'advertisements.stelnr',
                    'advertisements.refnr',
                    'advertisements.aksel',
                    'advertisements.price',
                    'advertisements.description',
                    'advertisements.user_id',
                    'advertisements.view',
                    'advertisements.slug',
                    'advertisements.paid',
                    'advertisements.video_url',
                    'advertisements.auto',
                    'advertisements.deleted_at',
                    'advertisements.location',
                    'advertisements.condition',
                    'advertisements.ad_type',
                    'advertisements.sales_rep_id'
                )->with(
                    'brand',
                    'user',
                    'sales_rep.dealer.country',
                    'user.country',
                    'category',
                    'subcategory',
                    'details.category_details',
                    'details.advertisment_details',
                    'images'
                )->where(function ($query) use ($request) {
                    $query->when(isset($request->id), function ($q) use ($request) {
                        return $q->where('advertisements.id', $request->id);
                    })->when(isset($request->slug), function ($q) use ($request) {
                        return $q->where('advertisements.slug', $request->slug);
                    });
                })->first();


            $check = AdvertisementLogs::where('user_ip', $request->ip())
                ->where('advertisement_id', $ads->id)
                ->where('type', 'view')
                ->first();

            if (!$check) {
                $data = new AdvertisementLogs([
                    'user_ip' => $request->ip(),
                    'advertisement_id' => $ads->id,
                    'advertisement_user_id' => $ads->user->id,
                    'type' => 'view'
                ]);
                $data->save();

                $ads->increment('view');
            }

            return $this->baseResponse(true, "Advertisement Details", $ads);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, "", null, $exception);
        }
    }

    public function dealerAdvertisements(Request $request)
    {
        try {

            $type = isset($request->filter["boosted"]);

            $ads = Advertisement::select(
                'advertisements.id',
                'advertisements.category_id',
                'advertisements.brand_id',
                'advertisements.opbygning',
                'advertisements.currency_id',
                'advertisements.year',
                'advertisements.mileage',
                'advertisements.date_registered',
                'advertisements.weight',
                'advertisements.model',
                'advertisements.stelnr',
                'advertisements.refnr',
                'advertisements.aksel',
                'advertisements.price',
                'advertisements.description',
                'advertisements.user_id',
                'advertisements.sales_rep_id',
                'advertisements.view',
                'advertisements.contacted',
                'advertisements.slug',
                'advertisements.deleted_at',
                'advertisements.location',
                'advertisements.condition',
                'advertisements.ad_type',
                'advertisements.sales_rep_id',
                'advertisements.boosted',
                'advertisements.paid',
                DB::raw('IF(advertisements.paid=0, 0, 1) as for_boost'),
                DB::raw('IFNULL(payments.selected, false) as selected'),
                'payments.package_type',
                'payment_packages.name as package_name',
                'payment_packages.api_price_id as package_api_price_id',
                DB::raw('IFNULL(payment_packages.currency, "") as package_currency'),
                DB::raw('IFNULL(payment_packages.price, 0.00) as package_price'),
                'payment_packages.monthly_duration as package_duration',
                DB::raw('DATE_FORMAT(DATE_SUB(payments.expiration_date, INTERVAL (payment_packages.monthly_duration) MONTH), "%Y-%m-%d") as package_start_date'),
                DB::raw('DATE_FORMAT(payments.expiration_date, "%Y-%m-%d") as package_expiration_date'),
                DB::raw('IF(advertisements.paid=1 and payments.expired=0, "Paid", IF(advertisements.paid=1 and payments.expired=1, "Expired", IF(advertisements.auto=1, "Auto", "Unpaid"))) as ads_status')
            )->with(
                'brand',
                'user',
                'sales_rep',
                'user.country',
                'category',
                'subcategory',
                'details.category_details',
                'details.advertisment_details',
                'images'
            )
                ->leftJoin('payments', function ($join) use ($type) {
                    $join->on('advertisements.id', '=', 'payments.advertisement_id');
                    $join->on('advertisements.user_id', '=', 'payments.client_id');
                    $join->where('payments.type', '=', $type == 1 ? $type : 0);
                })
                ->leftJoin('payment_packages', 'payments.package_type', '=', 'payment_packages.id')
                ->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->leftJoin('users', 'advertisements.user_id', '=', 'users.id')
                ->leftJoin('user_types', 'users.type', '=', 'user_types.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.id')
                ->where(function ($query) use ($request) {
                    $query
                        ->where(function ($query) use ($request) {
                            $query->when(!$this->checkAdmin($request), function ($q) use ($request) {
                                return $q->where('user_id', $request->user()->id);
                            });
                        })
                        ->where(function ($query) use ($request) {
                            $query
                                ->orWhere('advertisements.year', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.mileage', '<=', '%' . $request->search . '%')
                                ->orWhere('advertisements.model', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.stelnr', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.refnr', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.aksel', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.description', 'like', '%' . $request->search . '%')
                                ->orWhere('countries.name', 'like', '%' . $request->search . '%')
                                ->orWhere('categories.name', 'like', '%' . $request->search . '%')
                                ->orWhere('brands.name', 'like', '%' . $request->search . '%')
                                ->orWhere('subcategories.name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.company_name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.last_name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.first_name', 'like', '%' . $request->search . '%');
                        })
                        ->where(function ($query) use ($request) {
                            $query
                                ->when(isset($request->filter["category"]), function ($q) use ($request) {
                                    return $q->where('category_id', $request->filter["category"]);
                                })
                                ->when(isset($request->filter["brand"]), function ($q) use ($request) {
                                    return $q->where('brand_id', $request->filter["brand"]);
                                })
                                ->when(isset($request->filter["currency_id"]), function ($q) use ($request) {
                                    return $q->where('currency_id', $request->filter["currency_id"]);
                                })
                                ->when(isset($request->filter["subcategory"]), function ($q) use ($request) {
                                    return $q->where('opbygning', $request->filter["subcategory"]);
                                })
                                ->when(isset($request->filter["paid"]), function ($q) use ($request) {
                                    return $q->where('paid', $request->filter["paid"]);
                                })
                                ->when(isset($request->filter["expired"]), function ($q) use ($request) {
                                    return $q->where('payments.expired', $request->filter["expired"]);
                                })
                                ->when(isset($request->filter["auto"]), function ($q) use ($request) {
                                    return $q->where('auto', $request->filter["auto"]);
                                })
                                ->when(isset($request->filter["active"]), function ($q) use ($request) {
                                    return $q
                                        ->where('payments.expired', 0)
                                        ->where('payments.ref_no', '!=', "0")
                                        ->where('advertisements.paid', 1)
                                        ->orWhere('advertisements.auto', 1);
                                })
                                ->when(isset($request->filter["created"]), function ($q) use ($request) {
                                    return $q
                                        ->whereIn('advertisements.paid', array(0, 1))
                                        ->where('advertisements.auto', 0);
                                })
                                ->when(isset($request->filter["id"]), function ($q) use ($request) {
                                    return $q->where('advertisements.id', $request->filter["id"]);
                                });
                        })
                        ->when(isset($request->filter["boosted"]), function ($q) use ($request) {
                            return $q->where('boosted', $request->filter["boosted"]);
                        });
                })
                ->orderBy('advertisements.id', 'desc')
                ->paginate($request->count);

            return $this->baseResponse(true, "Dealer Advertisements Lists", $ads);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function dealerAdvertisementsTotals(Request $request)
    {
        try {

            $ads = DB::table('advertisements')
                ->select(
                    DB::raw('count(advertisements.id) as total_ads'),
                    DB::raw('sum(advertisements.view) as total_views'),
                    DB::raw('sum(advertisements.contacted) as total_inquiries')
                )
                ->leftJoin('payments', function ($join) {
                    $join->on('advertisements.id', '=', 'payments.advertisement_id');
                    $join->on('advertisements.user_id', '=', 'payments.client_id');
                    $join->where('payments.type', '=', 0);
                })
                ->leftJoin('payment_packages', 'payments.package_type', '=', 'payment_packages.id')
                ->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->leftJoin('users', 'advertisements.user_id', '=', 'users.id')
                ->leftJoin('user_types', 'users.type', '=', 'user_types.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.id')
                ->where(function ($query) use ($request) {
                    $query
                        ->where(function ($query) use ($request) {
                            $query->when(!$this->checkAdmin($request), function ($q) use ($request) {
                                return $q->where('advertisements.user_id', $request->user()->id);
                            });
                        })
                        ->where(function ($query) use ($request) {
                            $query
                                ->orWhere('advertisements.year', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.mileage', '<=', '%' . $request->search . '%')
                                ->orWhere('advertisements.model', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.stelnr', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.refnr', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.aksel', 'like', '%' . $request->search . '%')
                                ->orWhere('advertisements.description', 'like', '%' . $request->search . '%')
                                ->orWhere('countries.name', 'like', '%' . $request->search . '%')
                                ->orWhere('categories.name', 'like', '%' . $request->search . '%')
                                ->orWhere('brands.name', 'like', '%' . $request->search . '%')
                                ->orWhere('subcategories.name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.company_name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.last_name', 'like', '%' . $request->search . '%')
                                ->orWhere('users.first_name', 'like', '%' . $request->search . '%');
                        })
                        ->where(function ($query) use ($request) {
                            $query
                                ->when(isset($request->filter["category"]), function ($q) use ($request) {
                                    return $q->where('categories.category_id', $request->filter["category"]);
                                })
                                ->when(isset($request->filter["brand"]), function ($q) use ($request) {
                                    return $q->where('brands.brand_id', $request->filter["brand"]);
                                })
                                ->when(isset($request->filter["currency_id"]), function ($q) use ($request) {
                                    return $q->where('advertisements.currency_id', $request->filter["currency_id"]);
                                })
                                ->when(isset($request->filter["subcategory"]), function ($q) use ($request) {
                                    return $q->where('advertisements.opbygning', $request->filter["subcategory"]);
                                })
                                ->when(isset($request->filter["paid"]), function ($q) use ($request) {
                                    return $q->where('advertisements.paid', $request->filter["paid"]);
                                })
                                ->when(isset($request->filter["expired"]), function ($q) use ($request) {
                                    return $q->where('payments.expired', $request->filter["expired"]);
                                })
                                ->when(isset($request->filter["auto"]), function ($q) use ($request) {
                                    return $q->where('advertisements.auto', $request->filter["auto"]);
                                })
                                ->when(isset($request->filter["active"]), function ($q) use ($request) {
                                    return $q
                                        ->where('payments.expired', 0)
                                        ->where('payments.ref_no', '!=', "0")
                                        ->where('advertisements.paid', 1)
                                        ->orWhere('advertisements.auto', 1);
                                })
                                ->when(isset($request->filter["created"]), function ($q) use ($request) {
                                    return $q
                                        ->whereIn('advertisements.paid', array(0, 1))
                                        ->where('advertisements.auto', 0);
                                })
                                ->when(isset($request->filter["id"]), function ($q) use ($request) {
                                    return $q->where('advertisements.id', $request->filter["id"]);
                                });
                        });
                })
                ->groupBy('advertisements.user_id')
                ->get();

            return $this->baseResponse(true, "Dealer Advertisements Totals", $ads);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function dealerDashboard(Request $request)
    {
        try {
            $activeAds = Advertisement::where('user_id', $request->user()->id)
                ->where('deleted_at', null)
                ->count();

            $totalViews = Advertisement::where('user_id', $request->user()->id)
                ->where('deleted_at', null)
                ->sum('view');

            $totalMessages = Message::where('to', $request->user()->id)->count();

            $result = array(
                "active_ads" => $activeAds,
                "total_views" => intval($totalViews),
                "total_messages" => $totalMessages
            );

            return $this->baseResponse(true, "Dealer Dashboard", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function dealerFeaturedAds(Request $request)
    {
        try {
            $feturedAds = Advertisement::whereHas('payment', function ($query) use ($request) {
                $query->where('client_id', $request->user()->id)
                    ->where('expired', false);
            })->paginate($request->count);

            return $this->baseResponse(true, "Dealer Featured Ads", $feturedAds);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function frequentViewAd(Request $request)
    {
        try {
            $ads = Advertisement::select(
                'advertisements.id',
                'advertisements.category_id',
                'advertisements.brand_id',
                'advertisements.opbygning',
                'advertisements.currency_id',
                'advertisements.year',
                'advertisements.mileage',
                //'advertisements.location',
                'advertisements.weight',
                'advertisements.model',
                'advertisements.stelnr',
                'advertisements.refnr',
                'advertisements.aksel',
                'advertisements.price',
                'advertisements.description',
                'advertisements.user_id',
                'advertisements.sales_rep_id',
                'advertisements.slug',
                'advertisements.deleted_at'
            )->with(
                'brand',
                'user',
                'sales_rep',
                'user.country',
                'category',
                'subcategory',
                'details.category_details',
                'details.advertisment_details',
                'images'
            )->take($request->count)->get();

            return $this->baseResponse(true, "Most Viewed Ads", $ads);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, $exception->getMessage(), null, $exception);
        }
    }

    public function getAdminAds(Request $request)
    {
        try {
            if (isset($request->filter["currency"])) {
                currency()->setUserCurrency($request->filter["currency"]);
            }

            $parent = false;
            if (isset($request->filter["search-input"]["parent"]))
                $parent = $request->filter["search-input"]["parent"];

            $ads = Advertisement::withTrashed()
                ->select(
                    'advertisements.id',
                    'advertisements.category_id',
                    'advertisements.brand_id',
                    'advertisements.opbygning',
                    'advertisements.currency_id',
                    'advertisements.year',
                    'advertisements.mileage',
                    //'advertisements.location',
                    'advertisements.weight',
                    'advertisements.model',
                    'advertisements.stelnr',
                    'advertisements.refnr',
                    'advertisements.aksel',
                    'advertisements.price',
                    'advertisements.description',
                    'advertisements.user_id',
                    'advertisements.slug',
                    'advertisements.deleted_at',
                    'advertisements.location',
                    'advertisements.condition',
                    'advertisements.ad_type',
                    'advertisements.sales_rep_id'
                )->with(
                    'brand',
                    'user',
                    'sales_rep',
                    'user.country',
                    'category',
                    'subcategory',
                    'details.category_details',
                    'details.advertisment_details',
                    'images'
                )->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->leftJoin('users', 'advertisements.user_id', '=', 'users.id')
                ->leftJoin('user_types', 'users.type', '=', 'user_types.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.id')
                ->leftJoin('payments', function ($join) {
                    $join->on('advertisements.id', '=', 'payments.advertisement_id');
                    $join->on('advertisements.user_id', '=', 'payments.client_id');
                    $join->where('payments.type', '=', 0);
                })
                ->where(function ($q) use ($request, $parent) {
                    $q->where(function ($query) use ($request) {
                        $query
                            ->where('payments.expired', 0)
                            ->Where('advertisements.paid', 1)
                            ->orWhere('advertisements.auto', 1);
                    })
                        ->where(function ($query) use ($request) {
                            $query
                                ->where('advertisements.description', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('advertisements.stelnr', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('advertisements.refnr', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('advertisements.aksel', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('advertisements.model', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('countries.name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('categories.name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('brands.name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('subcategories.name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('users.company_name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('users.last_name', 'like', '%' . $request->filter['search'] . '%')
                                ->orWhere('users.first_name', 'like', '%' . $request->filter['search'] . '%');
                        })
                        ->where(function ($query) use ($request, $parent) {
                            $query
                                ->when((isset($request->filter["search-input"]["category_id"]) && !$parent), function ($query) use ($request) {
                                    return $query->where('advertisements.category_id', $request->filter["search-input"]["category_id"]);
                                })
                                ->when((isset($request->filter["search-input"]["category_id"]) && $parent), function ($query) use ($request) {
                                    return $query->where('categories.parent_id', $request->filter["search-input"]["category_id"])
                                        ->orWhere('advertisements.category_id', $request->filter["search-input"]["category_id"]);
                                });
                        })
                        ->where(function ($query) use ($request) {
                            $query
                                ->when(isset($request->filter["search-input"]["country_id"]), function ($query) use ($request) {
                                    return $query->where('countries.id', $request->filter["search-input"]["country_id"]);
                                })
                                ->when(isset($request->filter["search-input"]["year_from"], $request->filter["search-input"]["year_to"]), function ($query) use ($request) {
                                    return $query->whereBetween('advertisements.year', [$request->filter["search-input"]["year_from"], $request->filter["search-input"]["year_to"]]);
                                })
                                ->when(isset($request->filter["search-input"]["brand_id"]), function ($query) use ($request) {
                                    return $query->where('advertisements.brand_id', $request->filter["search-input"]["brand_id"]);
                                })
                                ->when(isset($request->filter["search-input"]["structure"]), function ($query) use ($request) {
                                    return $query->where('advertisements.opbygning', $request->filter["search-input"]["structure"]);
                                })
                                ->when(isset($request->filter["search-input"]["mileage"]), function ($query) use ($request) {
                                    return $query->where('advertisements.mileage', '<=', $request->filter["search-input"]["mileage"]);
                                })
                                ->when(isset($request->filter["search-input"]["price_from"], $request->filter["search-input"]["price_to"]), function ($query) use ($request) {
                                    return $query->whereBetween('advertisements.price', [$request->filter["search-input"]["price_from"] === "0" ? 0 : $request->filter["search-input"]["price_from"], $request->filter["search-input"]["price_to"]]);
                                })
                                ->when(isset($request->filter["search-input"]["user_id"]), function ($query) use ($request) {
                                    return $query->where('advertisements.user_id', $request->filter["search-input"]["user_id"]);
                                })
                                ->when(isset($request->filter["search-input"]["ad_type"]), function ($query) use ($request) {
                                    return $query->where('advertisements.ad_type', $request->filter["search-input"]["ad_type"]);
                                })
                                ->when(isset($request->filter["search-input"]["status"]), function ($query) use ($request) {
                                    $query->when($request->filter["search-input"]["status"] == 1, function ($query) use ($request) {
                                        return $query->whereNull('advertisements.deleted_at');
                                    })->when($request->filter["search-input"]["status"] == 0, function ($query) use ($request) {
                                        return $query->whereNotNull('advertisements.deleted_at');
                                    });
                                })
                                ->when(isset($request->filter["slug"]), function ($query) use ($request) {
                                    return $query->where('users.slug', $request->filter["slug"]);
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
                ->orderBy('brands.name','asc')
                ->orderBy('advertisements.model','asc')
                ->orderBy(isset($request->filter['sortValue']) ? $request->filter['sortValue'] : 'advertisements.created_at', isset($request->filter['sortOrder']) ? $request->filter['sortOrder'] : 'asc')
                ->paginate($request->filter['count']);

            return $this->baseResponse(true, "Advertisement List", $ads);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, $exception->getMessage(), null, $exception);
        }
    }

    public function getAdminAdDetails(Request $request)
    {
        try {

            if (isset($request->currency)) {
                currency()->setUserCurrency($request->currency);
            }

            $ads = Advertisement::withTrashed()
                ->select(
                    'advertisements.id',
                    'advertisements.category_id',
                    'advertisements.brand_id',
                    'advertisements.opbygning',
                    'advertisements.currency_id',
                    'advertisements.year',
                    'advertisements.mileage',
                    //'advertisements.location'
                    'advertisements.date_registered',
                    'advertisements.weight',
                    'advertisements.model',
                    'advertisements.stelnr',
                    'advertisements.refnr',
                    'advertisements.aksel',
                    'advertisements.price',
                    'advertisements.description',
                    'advertisements.user_id',
                    'advertisements.sales_rep_id',
                    'advertisements.view',
                    'advertisements.slug',
                    'advertisements.paid',
                    'advertisements.video_url',
                    'advertisements.auto',
                    'advertisements.deleted_at'
                )->with(
                    'brand',
                    'user',
                    'sales_rep',
                    'user.country',
                    'category',
                    'subcategory',
                    'details.category_details',
                    'details.advertisment_details',
                    'images'
                )->where(function ($query) use ($request) {
                    $query->when(isset($request->id), function ($q) use ($request) {
                        return $q->where('advertisements.id', $request->id);
                    })->when(isset($request->slug), function ($q) use ($request) {
                        return $q->where('advertisements.slug', $request->slug);
                    });
                })->first();


            return $this->baseResponse(true, "Advertisement Details", $ads);
        } catch (\Exception $exception) {
            return $this->baseResponse(false, "", null, $exception);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $check = Advertisement::where('id', $id)
                ->first();

            if (!$check) {
                return $this->baseResponse(false, "Record doesn't exist", null);
            }

            $data = Advertisement::find($id);
            $data->delete();

            return $this->baseResponse(true, "Advertisement  removed successfully", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }
}
