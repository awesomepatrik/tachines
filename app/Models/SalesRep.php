<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Awobaz\Compoships\Compoships;

class SalesRep extends Model
{
    protected $guarded = [];
    protected $table = 'sales_representative';

    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected  $appends = ['active' , 'is_standard_value'];

    public function getActiveAttribute()
    {
        return $this->getAttributeValue('deleted_at') == null ? true : false;
    }

    public function getIsStandardValueAttribute()
    {
        return $this->getAttribute('is_standard') == 1 ? "Yes": "No";
    }

    public function dealer()
    {
        return $this->hasOne(User::class, 'id', 'dealer_id');
    }
}
