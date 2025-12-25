<?php

namespace App\Http\Controllers;

use App\Helpers\HubspotHelper;
use Illuminate\Http\Request;

class HubSpotController extends Controller
{
    //

    public function createNote(Request $request){
        $hubSpotHelper = new HubspotHelper();
        $contact = $hubSpotHelper->createNote($request->user(), $request->message);

        if($contact->status){
            return $this->baseResponse(true,"Create Contact Note", $contact);
        }else{
            return $this->baseResponse(false,"Error!", null, $contact->result);
        }
    }
}
