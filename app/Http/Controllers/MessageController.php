<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $messages = Message::where('to', $request->user()->id)
                ->where('read', false)
                ->get();

            return $this->baseResponse(true, "Message List", $messages);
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
    public function show(Request $request)
    {
        try{
            $messages = Message::with('from')
                ->where('id',$request->id)
                ->where('read', false)
                ->first();

            $messages->read = true;
            $messages->save();

            return $this->baseResponse(true,"Message List", $messages);
        }catch(\Exception $e){
            return $this->baseResponse(false,"",null,$e);
        }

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