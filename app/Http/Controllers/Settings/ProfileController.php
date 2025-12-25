<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Update the user's profile information.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $data = User::withTrashed()
                ->select('id', 'name', 'email', 'phone', 'address', 'type', 'website', 'country_id', 'photo', 'deleted_at')
                ->with('user_type', 'country.currency', 'country')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('id', $request->filter['id']);
                    })->when(isset($request->filter['email']), function ($query) use ($request) {
                        return $query->where('email', $request->filter['email']);
                    });
                })
                ->get();

            return $this->baseResponse(true, "List of Users", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();
        try {

            $id = '';

            if ($this->checkAdmin($request) && isset($request->user_id) != '') {
                $id = $request->user_id;
            } else if (!$this->checkAdmin($request) && isset($request->user_id) != '') {
                return $this->baseResponse(false, 'Invalid user type', null);
            } else {
                $id = $request->user()->id;
            }

            $user = User::withTrashed()->with('user_type')->find($id);

            $this->validate($request, [
                'name' => 'required',
                'email' => 'required|email|unique:users,email,' . $user->id,
            ]);

            if ($request->hasFile('photo')) {
                $image = $request->file('photo');
                $name = $image->getClientOriginalName();
                $path = $image->storeAs('upload/profile/photo/' . $user->id, $name, 's3');
            }

            $fields = array(
                'name' => $request->name ? $request->name : ($user ? $user->name : null),
                'email' => $request->email ? $request->email : ($user ? $user->email : null),
                'password' => $request->password ? bcrypt($request->password) : ($user ? $user->password : null),
                'phone' => $request->phone ? $request->phone : ($user ? $user->phone : null),
                'address' => $request->address ? $request->address : ($user ? $user->address : null),
                'country_id' => $request->country_id ? $request->country_id : ($user ? $user->country_id : null),
                'website' => $request->website ? $request->website : ($user ? $user->website : null),
                'photo' => $request->hasFile('photo') ? env('AWS_BUCKET_URL') . $path : ($user ? $user->photo : null),
                'type' => $request->type ? $request->type : ($user ? $user->type : null),
            );

            if (isset($request->status)) {
                $fields['deleted_at'] = $request->status ? null : now();
            }

            $data = User::withTrashed()
                ->updateOrCreate(
                    ['id' => $user ? $user->id : $id],
                    $fields
                );

            DB::commit();

            return $data;
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }
}
