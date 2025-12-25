<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Payments;
use App\Models\Advertisement;

class PaymentsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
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

            $id = '';
            $type = isset($request->is_boost);

            $adsEntry = Payments::where('client_id', $request->client_id)
                ->where('advertisement_id', $request->advertisement_id)
                ->where('type', $type == 1 ? $type : 0)
                ->first();

            if ($adsEntry) {
                $id = $adsEntry->id;
            } else {
                $id = $request->id;
            }

            $fields = array(
                'selected' => $request->selected,
                'client_id' => $request->client_id,
                'advertisement_id' => $request->advertisement_id,
                'package_type' => $request->package_type,
                'payment_type' => $request->payment_type,
                'ref_no' => $request->ref_no,
                'expiration_date' => $request->expiration_date,
                'expired' => $request->expired,
                'type' => $type == 1 ? $type : 0
            );

            $data = Payments::updateOrCreate(
                ['id' => $id],
                $fields
            );
            $data->save();

            DB::commit();

            return $this->baseResponse(true, "Payment Entry", $data);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function success_boost(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = '';

            $adsEntry = Payments::where('client_id', $request->client_id)
                ->where('advertisement_id', $request->advertisement_id)
                ->where('type', 1)
                ->first();

            if ($adsEntry) {
                $id = $adsEntry->id;
            } else {
                $id = $request->id;
            }

            $fields = array(
                'client_id' => $request->client_id,
                'advertisement_id' => $request->advertisement_id,
                'package_type' => $request->package_type,
                'ref_no' => $request->ref_no,
                'type' => 1,
            );

            $data = Payments::updateOrCreate(
                ['id' => $id],
                $fields
            );
            $data->save();

            $advertisement = Advertisement::updateOrCreate(
                ['id' => $request->advertisement_id],
                ['boosted' => 2, 'boostentry' => $adsEntry->updated_at]
            );
            $advertisement->save();

            // extend ads expiration if its below the desired boost
            $advertisementExtend = Payments::updateOrCreate(
                ['advertisement_id' => $request->advertisement_id],
                ['expiration_date' => $adsEntry->expiration_date]
            );
            $advertisementExtend->save();
            

            DB::commit();

            return $this->baseResponse(true, "Payment Boost Entry", $data);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function success(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = '';

            $adsEntry = Payments::where('client_id', $request->client_id)
                ->where('advertisement_id', $request->advertisement_id)
                ->first();

            if ($adsEntry) {
                $id = $adsEntry->id;
            } else {
                $id = $request->id;
            }

            $fields = array(
                'client_id' => $request->client_id,
                'advertisement_id' => $request->advertisement_id,
                'package_type' => $request->package_type,
                'ref_no' => $request->ref_no,
            );

            $data = Payments::updateOrCreate(
                ['id' => $id],
                $fields
            );
            $data->save();

            $advertisement = Advertisement::updateOrCreate(
                ['id' => $request->advertisement_id],
                ['paid' => $request->paid]
            );
            $advertisement->save();

            DB::commit();

            return $this->baseResponse(true, "Payment Entry", $advertisement);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function fake(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = '';

            $adsEntry = Payments::where('client_id', $request->client_id)
                ->where('advertisement_id', $request->advertisement_id)
                ->first();

            if ($adsEntry) {
                $id = $adsEntry->id;
            } else {
                $id = $request->id;
            }

            $fields = array(
                'selected' => 1,
                'client_id' => $request->client_id,
                'advertisement_id' => $request->advertisement_id,
                'payment_type' => 1,
                'package_type' => 1,
                'ref_no' => 'fake_reference_no_a1i5T6xRprdIM59ZGipwQAJc5ihRBrPcuaAnY4VMeSfCW0hyz6R1bQ4WdV',
                'expiration_date' => '2025-01-01',
                'expired' => 0,
            );

            $data = Payments::updateOrCreate(
                ['id' => $id],
                $fields
            );
            $data->save();

            $advertisement = Advertisement::updateOrCreate(
                ['id' => $request->advertisement_id],
                ['paid' => $request->paid]
            );
            $advertisement->save();

            DB::commit();

            return $this->baseResponse(true, "Payment Entry", $data);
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
