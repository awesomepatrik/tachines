<?php

namespace App\Http\Controllers;

use App\Models\BannerPosition;
use Illuminate\Http\Request;

class BannerPositionController extends Controller
{
    //

    public function index(){
        try{
            $data = BannerPosition::select('id', 'position as value')->get();

            return $this->baseResponse(true, "Banner Positions", $data);

        }catch(\Exception $e){
            return $this->baseResponse(false,"", null, $e);
        }
    }
}
