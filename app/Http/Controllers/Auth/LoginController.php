<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\VerifyEmailException;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user  &&  Hash::check($request->password, $user->password)) {
            $token = $user->createToken($request->device_name)->plainTextToken;

            return response()->json(array(
                "success" => true,
                "type" => "Bearer",
                "token" => $token
            ));
        }else{
            return response()->json(array(
                "success" => false,
                "type" => "Bearer",
                "token" => null
            ));
        }

    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required',
        ]);


        $user = User::where('email', $request->email)
            ->where('type', 3)
            ->first();

        if ($user  &&  Hash::check($request->password, $user->password)) {
            $token = $user->createToken($request->device_name)->plainTextToken;

            return response()->json(array(
                "success" => true,
                "type" => "Bearer",
                "token" => $token
            ));
        }else{
            return response()->json(array(
                "success" => false,
                "type" => "Bearer",
                "token" => null
            ));
        }

    }

    public function logout(Request $request)
    {
        try{
//            PersonalAccessToken::findToken($request->bearerToken())->delete();
            $request->user()->currentAccessToken()->delete();
            return response()->json(array(
                "message" => "Successfully logged out!"
            ));
        }catch (\Exception $e){
            return $this->baseResponse(false,"",$e);
        }

    }
}
