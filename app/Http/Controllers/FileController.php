<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{

    public function uploadProfile(Request $request){
        try {
            $path = 'upload/user/profile/'.$request->user()->id . '/'.str_replace('tmp/', '', $request->key);
            Storage::copy(
                $request->input('key'),
                $path
            );
            $result = array(
                "key" => $request->input('key'),
                "path" => $path
            );

            $user = User::find($request->user_id);
            $user->photo = env('BUCKET_URL').$path;
            $user->save();
            return $this->baseResponse(true,"Successfully upload photo", $result);
        }catch (\Exception $exception){
            $this->baseResponse(false,"",null,$exception);
        }

    }

    public function uploadFile(Request $request){
        try {
            $path = $request->path.'/' .str_replace('tmp/', '', $request->key);
            Storage::copy(
                $request->key,
                $path
            );
            $result = array(
                "key" => $request->key,
                "path" =>env('BUCKET_URL').$path
            );

            return $this->baseResponse(true,"Successfully upload file", $result);
        }catch (\Exception $exception){
            $this->baseResponse(false,"",null,$exception);
        }

    }

}

?>