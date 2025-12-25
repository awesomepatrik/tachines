<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/welcome', function () {
//     return view('welcome');
// });

// Bypass vendor
Route::post(
    '/vapor/signed-storage-url',
    [\App\Http\Controllers\VaporSignedStorageUrlController::class, 'store']
)->middleware('auth:sanctum');

Route::get(
    '/generate/tmp/password',
    function(){
        $randString = \Illuminate\Support\Str::random(8);
        $encryptyedString = bcrypt($randString);

        return response()->json(array(
            "password" => $randString,
            "encrypted" => $encryptyedString
        ));
    }
);
