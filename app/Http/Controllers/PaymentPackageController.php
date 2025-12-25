<?php

namespace App\Http\Controllers;

use App\Models\PaymentPackage;
use Illuminate\Http\Request;

class PaymentPackageController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $dataQ = PaymentPackage::select('id', 'name','monthly_duration', 'api_price_id', 'is_subscription', 'status', 'price', 'currency','text_translation')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['id']);
                    })->when(isset($request->filter['name']), function ($query) use ($request) {
                        return $query->where('name', 'like', '%' . $request->filter['name'] . '%');
                    });
                })
                ->get();


            return $this->baseResponse(true, "List of Packages", $dataQ);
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

?>