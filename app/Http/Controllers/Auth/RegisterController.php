<?php

namespace App\Http\Controllers\Auth;


use App\Helpers\HubspotHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use RegistersUsers;

    public function register(Request $request)
    {
        DB::beginTransaction();
        try {

            $validator = $this->validator($request->all());

            if($validator->fails()){
                $error_message = $validator->getMessageBag();
                return $this->baseResponse(false,  $error_message->first(), $error_message->first());
            }

            //Initiate create user
            event(new Registered($user = $this->create($request)));

            $createdUser = User::with('user_type','country.currency')->where('id',$user->id)->first();
            if ($response = $this->registered($request, $createdUser)) {

                $hubSpotHelper = new HubspotHelper();

                //Create HubSpot Company
                if($request->type == 2){
                    $company = $hubSpotHelper->createCompany($createdUser);
                    if(!$company->status){
                        DB::rollBack();
                        return $this->baseResponse(false, "Error in HubSpot Company Creation!",null, $company->hubSpotResult);
                    }
                }

                //Create Contact

                $searchContact = $hubSpotHelper->searchContact($createdUser)->hubSpotResult;
                if (count($searchContact) == 0) {
                    $contact = $hubSpotHelper->createContact($createdUser);
                    if (!$contact->status) {
                        DB::rollBack();
                    }
                } else {
                    $contact = $hubSpotHelper->updateContact($createdUser);
                    if (!$contact->status) {
                        DB::rollBack();
                        return $this->baseResponse(false, "Error in HubSpot Contact Creation!",null, $contact->hubSpotResult);
                    }
                }

                DB::commit();
                return $this->baseResponse(true, "Sucessfuly Registered User",$createdUser);
            }

            DB::commit();
            return $request->wantsJson()
                ? new JsonResponse([], 201)
                : redirect($this->redirectPath());

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->baseResponse(false, "", null, $exception);
        }

    }

    protected function registered(Request $request, User $user)
    {
        if ($user instanceof MustVerifyEmail) {
            return response()->json(['status' => trans('verification.sent')]);
        }

        return response()->json($user);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'email' => 'required|email:filter|max:255|unique:users',
            'password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
            'password_confirmation' => 'min:6'
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array $data
     * @return \App\Models\User
     */
    protected function create(Request $request)
    {

        $user = User::updateOrCreate(
            ['id' => isset($request->id) ? $request->id : 0],
            [
                'last_name' => $request->lastName,
                'first_name' => $request->firstName,
                'company_name' => $request->companyName,
                'email' => $request->email,
                'phone' => $request->phone_code .' '. $request->phone,
                'address' => $request->address,
                'country_id' => $request->country_id,
                'type' => $request->type,
                'website' => $request->website,
                'photo' => $request->photo,
                'password' => bcrypt($request->password)
            ]
        );
        $user->slug = Str::slug($request->firstName . ' '. $request->lastName). '-'. $user->id;
        $user->save();

        return $user;
    }

    protected function guard()
    {
        return Auth::guard();
    }
}
