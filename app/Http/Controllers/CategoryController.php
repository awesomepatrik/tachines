<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $includeAll = true;
            if(isset($request->include_all))
                $includeAll = $request->include_all;

            if($includeAll)
                $dataA = array(['id' => $request->filter['parent_id'], 'value' => 'All', 'name' => 'All']);

            $dataQ = Category::select('id', 'parent_id', 'name as value', 'image')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['id']);
                    })->when(isset($request->filter['name']), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->filter['name'] . '%');
                    })->when(isset($request->filter['parent_id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['parent_id'])
                            ->orWhere('parent_id', '=', $request->filter['parent_id']);
                    });
                })
                ->orderBy('name')
                ->get();

            if($includeAll)
                $data = array_merge($dataA, $dataQ->toArray());
            else
                $data = $dataQ;

            return $this->baseResponse(true, "List of categories", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function categoryForSelection()
    {
        try {
            $data = Category::select('id', 'parent_id', 'name as value', 'image')->take(12)->get();
            return $this->baseResponse(true, "List of categories selection", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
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
        DB::beginTransaction();
        try {

            if (!$this->checkAdmin($request)) {
                return $this->baseResponse(false, 'Invalid user type', null);
            } else {

                $data = Category::withTrashed()
                    ->updateOrCreate(
                        ['id' => $request->id],
                        [
                            'parent_id' => isset($request->parent_id) ? $request->parent_id : null,
                            'name' => $request->name,
                            'image' => $request->image,
                            'order' => $request->order,
                            'deleted_at' => $request->status ? null : now()
                        ]
                    );

                DB::commit();
            }

            return $this->baseResponse(true, "Successfuly saved category", $data);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function indexAdmin(Request $request)
    {
        try {
            $count = isset($request->count) ? $request->count : 10;
            $data = Category::withTrashed()
                ->when(!isset($request->id), function($query){
                    $query->whereNull('parent_id');
                })
                ->where(function($query) use($request){
                    $query->when(isset($request->status), function ($query) use ($request) {
                        $query->when($request->status == 1, function ($query) use ($request) {
                            return $query->whereNull('deleted_at');
                        })->when($request->status == 0, function ($query) use ($request) {
                            return $query->whereNotNull('deleted_at');
                        });
                    });
                })
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->id), function ($query) use ($request) {
                        return $query->where('id', $request->id);
                    })->when(isset($request->name), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->name . '%');
                    })
                    ->when(isset($request->parent_id), function ($query) use ($request) {
                        return $query->where('id', '=', $request->parent_id);
                    });
                });

            if (isset($request->id)) {
                $result = $data->first();
            } else {
                $result = $data->paginate($count);
            }

            return $this->baseResponse(true, "List of categories", $result);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    public function getSubCategories(Request $request)
    {
        try {
            $count = isset($request->count) ? $request->count : 10;
            $data = Category::withTrashed()
                ->where('parent_id', $request->parent_id)
                ->where('name', 'like', '%' . $request->name . '%')
                ->where(function($query) use($request){
                    $query->when(isset($request->status), function ($query) use ($request) {
                        $query->when($request->status == 1, function ($query) use ($request) {
                            return $query->whereNull('deleted_at');
                        })->when($request->status == 0, function ($query) use ($request) {
                            return $query->whereNotNull('deleted_at');
                        });
                    });
                })
                ->paginate($count);


            return $this->baseResponse(true, "List of Subcategories", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return Response
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int $id
     * @return Response
     */
    public function update($id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return Response
     */
    public function destroy($id)
    {
    }

    public function nodeCategories()
    {
        try {
            $dataA = array(['id' => '', 'value' => 'All', 'children_recursive' => []]);
            $categories = Category::with('childrenRecursive')
                ->whereNull('parent_id')
                ->select('id', 'name as value')
                ->get();

            $data = array_merge($dataA, $categories->toArray());

            return $this->baseResponse(true, "List of nested categories", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, "", null, $e);
        }
    }
}
