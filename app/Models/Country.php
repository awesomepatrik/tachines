<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model 
{

    protected $table = 'countries';
    protected $guarded = [];
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function currency(){
        return $this->hasOne(Currency::class, 'id', 'currency_id')->select('id','code','name','symbol','format','exchange_rate');
    }

    public function user(){
        return $this->hasOne(User::class,'country_id','id');
    }

}