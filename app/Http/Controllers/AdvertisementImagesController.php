<?php

namespace App\Http\Controllers;

use App\Models\AdvertisementImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdvertisementImagesController extends Controller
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
        AdvertisementImages::where('advertisement_id', $request->advertisementId)->delete();
        DB::beginTransaction();
        try {
            foreach ($request->images as $image) {

                $name = time() . $image->getClientOriginalName();
                $filePath = 'upload/dealer/advertisement/' . $name;
                Storage::disk('s3')->put($filePath, file_get_contents($image));
                $path = Storage::disk('s3')->url($filePath);

                $advertisement_images = AdvertisementImages::withTrashed()
                    ->updateOrCreate(
                        ['advertisement_id' => $request->advertisementId, 'image_url' => $path],
                        ['advertisement_id' => $request->advertisementId, 'image_url' => $path, 'order' => 0]
                    );
                $advertisement_images->restore();
                DB::commit();
            }

            $images = AdvertisementImages::where('advertisement_id', $request->advertisementId)->get();
            return $this->baseResponse(true,"Advertisement Images",$images );
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->baseResponse(false, "", null, $exception);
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

?>