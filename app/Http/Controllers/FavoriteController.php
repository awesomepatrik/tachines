<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Favorite;

class FavoriteController extends Controller
{

    use AuthenticatesUsers;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        try {
            $data = Favorite::select('favorites.id', 'favorites.user_id', 'favorites.advertisement_id')

                ->with('advertisements.brand', 'advertisements.user', 'advertisements.user.country', 'advertisements.category', 'advertisements.subcategory')
                ->with(['advertisements.images' => function ($query) use ($request) {
                    $query->where('order', 1);
                }])
                ->with(['advertisements' => function ($query) use ($request) {
                    $query->withTrashed();
                }])
                ->leftJoin('advertisements', 'advertisements.id', '=', 'favorites.advertisement_id')
                ->leftJoin('subcategories', 'advertisements.opbygning', '=', 'subcategories.id')
                ->leftJoin('brands', 'advertisements.brand_id', '=', 'brands.id')
                ->leftJoin('categories', 'advertisements.category_id', '=', 'categories.id')
                ->where(function ($query) use ($request) {
                    $query->when(isset($request->filter['id']), function ($query) use ($request) {
                        return $query->where('favorites.id', $request->filter['id']);
                    });
                })
                ->where(function ($query) use ($request) {
                    $query
                        ->where('advertisements.description', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.stelnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.refnr', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.aksel', 'like', '%' . $request->search . '%')
                        ->orWhere('advertisements.model', 'like', '%' . $request->search . '%')
                        ->orWhere('categories.name', 'like', '%' . $request->search . '%')
                        ->orWhere('brands.name', 'like', '%' . $request->search . '%')
                        ->orWhere('subcategories.name', 'like', '%' . $request->search . '%');
                })
                ->where('favorites.user_id', $request->user()->id)
                ->paginate($request->count);

            return $this->baseResponse(true, "List of favorites", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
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
        try {
            $request->validate([
                'advertisement_id' => 'required'
            ]);

            $check = Favorite::where('user_id', $request->user()->id)
                ->where('advertisement_id', $request->get('advertisement_id'))
                ->first();

            if ($check) {
                $data = Favorite::find($check->id);
                $data->delete();
                return $this->baseResponse(true, "Unlike", $check->id);
            }

            $data = new Favorite([
                'user_id' => $request->user()->id,
                'advertisement_id' => $request->get('advertisement_id')
            ]);
            $data->save();

            return $this->baseResponse(true, "Like", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id)
    {
        try {
            $check = Favorite::where('user_id', $request->user()->id)
                ->where('id', $id)
                ->first();

            if (!$check) {
                return $this->baseResponse(false, "Record doesn't exist", null);
            }

            $data = Favorite::find($id);
            $data->delete();

            return $this->baseResponse(true, "Deleted", $data);
        } catch (\Exception $e) {
            return $this->baseResponse(false, $e->getMessage(), null, $e);
        }
    }
}
