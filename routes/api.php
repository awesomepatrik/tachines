<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\UserController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Route;

// Advertisement
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\AdvertisementImagesController;

use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\UserTypeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentPackageController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\HubSpotController;
use App\Http\Controllers\SyncDataController;
use App\Http\Controllers\CronFrequencyController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\AdvertisementLogsController;
use App\Http\Controllers\SalesRepController;
use App\Http\Controllers\UserInvitationController;
use App\Http\Controllers\BannerPositionController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('logout', [LoginController::class, 'logout']);
    Route::get('user', [UserController::class, 'current']);

    //Dealer and Buyer
    Route::post('settings/profile', [ProfileController::class, 'update']);
    Route::patch('settings/password', [PasswordController::class, 'update']);

    //Dealer
    Route::get('dealer/dashboard', [AdvertisementController::class, 'dealerDashboard']);
    Route::get('dealer/messages', [MessageController::class, 'index']);
    Route::post('dealer/messages/view', [MessageController::class, 'show']);
    Route::post('dealer/ads', [AdvertisementController::class, 'dealerAdvertisements']);
    Route::post('dealer/ads/totals', [AdvertisementController::class, 'dealerAdvertisementsTotals']);
    Route::post('dealer/ads/featured', [AdvertisementController::class, 'dealerFeaturedAds']);
    Route::post('dealer/ads/save', [AdvertisementController::class, 'store']);
    Route::post('dealer/ads/boost', [AdvertisementController::class, 'boost']);
    Route::post('dealer/ads/save_image', [AdvertisementImagesController::class, 'store']);
    Route::delete('dealer/ads/{id}',[AdvertisementController::class,'destroy']);

    //Buyer Favorites
    Route::post('favorites', [FavoriteController::class, 'index']);
    Route::post('favorites/save', [FavoriteController::class, 'store']);
    Route::delete('favorites/{id}', [FavoriteController::class, 'destroy']);

    //Buyer Sales Representative
    Route::post('salesreps', [SalesRepController::class, 'index']);
    Route::post('salesrepsdd', [SalesRepController::class, 'indexdd']);
    Route::post('salesrep/save', [SalesRepController::class, 'store']);
    Route::delete('salesrep/{id}', [SalesRepController::class, 'destroy']);

    //Dealer/Buyer Contact Logs
    Route::post('contactlogs', [AdvertisementLogsController::class, 'index']);
    Route::post('contactlogs/dealer', [AdvertisementLogsController::class, 'index_dealer']);
    Route::post('contactlogs/save', [AdvertisementLogsController::class, 'store']);
    Route::delete('contactlogs/{id}', [AdvertisementLogsController::class, 'destroy']);

    // Contact Sales People
    Route::post('contactbyemail', [MailController::class, 'contactByEmail']);

    // Send Receipt
    Route::post('sendreceipt', [MailController::class, 'sendReceipt']);

    // Users
    Route::post('updateUser',[UserController::class,'update']);

    Route::post('admin/brands', [BrandController::class, 'adminBrands']);
    Route::post('admin/brand/save', [BrandController::class, 'store']);

    // Admin Categories
    Route::post('admin/categories', [CategoryController::class, 'indexAdmin']);
    Route::post('admin/subcategories', [CategoryController::class, 'getSubCategories']);
    Route::post('admin/categories/save', [CategoryController::class, 'store']);

    Route::post('admin/ads', [AdvertisementController::class, 'getAdminAds']);
    Route::post('admin/ads/details', [AdvertisementController::class, 'getAdminAdDetails']);

    Route::post('admin/xmlFeeds', [SyncDataController::class, 'index']);
    Route::post('admin/xmlFeedDetails', [SyncDataController::class, 'getXMLFeedDetails']);
    Route::post('admin/saveXMLFeed', [SyncDataController::class, 'saveXMLFeed']);

    Route::post('admin/bannerAds', [BannerController::class, 'index']);
    Route::post('admin/saveBanner', [BannerController::class, 'saveBanner']);


    Route::post('admin/bannerPositions', [BannerPositionController::class, 'index']);

    Route::get('admin/dashboard', [UserController::class, 'getAdminDashboard']);
    Route::post('admin/users',[UserController::class,'getUsersAdmin']);

    Route::post('admin/salesrep', [SalesRepController::class,'indexAdmin']);

    //Uploaders
    //Re-usable file upload
    Route::post('uploadFile', [FileController::class, 'uploadFile']);
    //File upload for profile
    Route::post('uploadProfile', [FileController::class, 'uploadProfile']);

    // Process Payment
    Route::post('payments', [PaymentsController::class, 'store']);
    Route::post('payments/success', [PaymentsController::class, 'success']);
    Route::post('payments/success_boost', [PaymentsController::class, 'success_boost']);
    Route::post('payments/fake', [PaymentsController::class, 'fake']);

    //HubSpot API
    Route::post('hubspot/createNote', [HubSpotController::class, 'createNote']);
});


Route::post('login', [LoginController::class, 'login']);
Route::post('adminLogin', [LoginController::class, 'adminLogin']);
Route::post('register', [RegisterController::class, 'register']);

Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('password/reset', [ResetPasswordController::class, 'reset']);

Route::post('email/verify/{user}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('email/resend', [VerificationController::class, 'resend']);

Route::post('oauth/{driver}', [OAuthController::class, 'redirect']);
Route::get('oauth/{driver}/callback', [OAuthController::class, 'handleCallback'])->name('oauth.callback');

//Banner Ads
Route::post('bannerAds', [BannerController::class, 'indexBanner']);
Route::get('getCenterBanner',[BannerController::class,'getCenterBanner']);
Route::post('bannerClicked',[BannerController::class,'clickedBanner']);

// Advertisement
Route::post('ads', [AdvertisementController::class, 'index']);
Route::post('ads/details', [AdvertisementController::class, 'show']);
Route::post('ads/mostViewed', [AdvertisementController::class, 'frequentViewAd']);
Route::post('groupAds', [AdvertisementController::class, 'categoryCount']);

Route::post('reprocess', [SyncDataController::class, 'reProcess']);

Route::post('users',[UserController::class,'getUsers']);
Route::post('dealers',[UserController::class,'getDealers']);
Route::post('dealerList',[UserController::class,'getDealerList']);

//Master Data
Route::post('currencies', [CurrencyController::class, 'index']);
Route::post('categories', [CategoryController::class, 'index']);
Route::post('countries', [CountryController::class, 'index']);
Route::post('nodeCategories', [CategoryController::class, 'nodeCategories']);

Route::post('brands', [BrandController::class, 'index']);
Route::post('subcategories', [SubCategoryController::class, 'index']);
Route::post('packages', [PaymentPackageController::class, 'index']);
Route::get('usertypes', [UserTypeController::class, 'index']);
Route::get('categoryForSelection', [CategoryController::class, 'categoryForSelection']);
Route::get('cronFrequencies', [CronFrequencyController::class, 'index']);

Route::post('getUserInvitation', [UserInvitationController::class, 'getUserInvitation']);

Route::post('submitContact', [MailController::class, 'contactPost']);

