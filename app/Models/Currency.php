<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model 
{

    protected $table = 'currencies';
    public $timestamps = true;

    protected $guarded = [];

    protected $dates = ['deleted_at'];

    public function country(){
        return $this->hasOne(Country::class,'currency_id', 'id');
    }

}