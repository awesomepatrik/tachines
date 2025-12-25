<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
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
            $dataQ = SubCategory::select('id', 'category_id', 'name as value')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['id']);
                    })->when(isset($request->filter['name']), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->filter['name'] . '%');
                    })->when(isset($request->filter['category']), function ($query) use ($request) {
                        return $query->where('category_id',  $request->filter['category']);
                    });
                })
                ->orderBy('name')
                ->get();

            $data = array_merge($dataA, $dataQ->toArray());

            return $this->baseResponse(true, "List of subcategories", $data);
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
}
