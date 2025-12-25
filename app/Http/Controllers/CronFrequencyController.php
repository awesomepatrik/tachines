<?php

namespace App\Http\Controllers;

use App\Models\CronFrequency;
use Illuminate\Http\Request;

class CronFrequencyController extends Controller
{


    public function index()
    {
        try{
            $cron = CronFrequency::all();
            return $this->baseResponse(true,"List of frequencies", $cron);
        }catch (\Exception $e){
            return $this->baseResponse(false,"", null,$e);
        }

    }

}

?>