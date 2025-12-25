<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Awobaz\Compoships\Compoships;

class PaymentPackage extends Model 
{

    protected $table = 'payment_packages';
    public $timestamps = true;

    protected $appends = ['value'];

    use SoftDeletes;
    use Compoships;

    protected $dates = ['deleted_at'];
    protected $hidden = [
        'created_at','updated_at'
    ];


    public function getPriceAttribute($value){

        $price = (float) $value;
        $ads_currency = $this->getAttributeValue('currency');

        if(isset($ads_currency) )
            $code = $ads_currency;
        else
            $code = 'DKK';


        return $price > 0 ? currency($price, $code, $code) : 'Call for price';

    }

    public function getValueAttribute(){
        return $this->getAttributeValue('price') . ' / '. $this->getAttributeValue('name');
    }



}