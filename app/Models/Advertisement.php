<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\AdvertisementDetails;
use App\Models\AdvertisementImages;
use App\Models\AdvertisementCategory;
use App\Models\Brand;
use App\Models\User;
use App\Models\SalesRep;
use Awobaz\Compoships\Compoships;

class Advertisement extends Model
{

    protected $table = 'advertisements';
    protected $guarded = [];
    protected $with = [];
    public $timestamps = true;

    public $currency_id;
    use SoftDeletes;
    use Compoships;

    protected $dates = ['deleted_at'];

    protected $hidden = [
        'created_at',
        'updated_at',
        'brand_id',
        'user_id',
        'sales_rep_id',
        'category_id',
        'opbygning',

    ];

    protected $appends = [
        'original_price', 'converted_price', 'active', 'image_preview', 'fav', 'name'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id')->withTrashed();
    }

    public function sales_rep()
    {
        return $this->hasOne(SalesRep::class, 'id', 'sales_rep_id');
    }

    public function category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id')->withTrashed()->select('id', 'parent_id', 'name', 'image');
    }

    public function subcategory()
    {
        return $this->hasOne(SubCategory::class, 'id', 'opbygning')->select('id', 'category_id', 'name');
    }

    public function images()
    {
        return $this->hasMany(AdvertisementImages::class, 'advertisement_id', 'id');
    }

    public function brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id')->select('id', 'name');
    }

    public function details()
    {
        return $this->hasMany(AdvertisementCategory::class, 'advertisement_id', 'id')->select('id', 'advertisement_id', 'category_detail_id');
    }

    public function payment()
    {
        return $this->hasOne(Payments::class, ['client_id', 'advertisement_id'], ['user_id', 'id'], ['type', 0]);
    }


    public function favorites(){
        return $this->hasMany(Favorite::class,'advertisement_id','id');
    }

    /*Getters and Setter*/

    public function getActiveAttribute()
    {
        return $this->getAttributeValue('deleted_at') == null ? true : false;
    }

    public function getImagePreviewAttribute()
    {
        return $this->images()->count() > 0 ? $this->images()->get()[0]->image_url : '';
    }

    public function getFavAttribute(){
        $favorite = $this->favorites()->count();
        if($favorite > 0)
            return 2;
        else
            return 1;

    }
    public function getOriginalPriceAttribute()
    {
        $price = (float) $this->getAttributeValue('price');
//        $ads_currency = Currency::where('id', $this->getAttributeValue('currency_id'))->first()->code;
        $ads_currency = $this->user()->with('country.currency')->first();

        if(isset($ads_currency) && isset($ads_currency->country) && isset($ads_currency->country->currency))
            $code = $ads_currency->country->currency->code;
        else
            $code = 'DKK';


        return $price > 0 ? currency($price, $code, $code) : 'Call for price';
    }

    public function getConvertedPriceAttribute()
    {
        $price = (float) $this->getAttributeValue('price');
        $ads_currency = Currency::where('id', $this->getAttributeValue('currency_id'))->first();

        if(isset($ads_currency))
            $code = $ads_currency->code;
        else
            $code = 'DKK';

        $user_currency = currency()->getUserCurrency();

        $converted_price = $price > 0 ? currency($price, $code, $user_currency) : 'Call for price';
        return $converted_price;
    }

    public function getNameAttribute(){
        $brand = $this->brand()->first()->name;

        return $brand . ' ' .$this->getAttributeValue('model');
    }


}
