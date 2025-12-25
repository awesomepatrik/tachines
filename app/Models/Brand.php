<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Brand extends Model 
{

    protected $guarded = [];
    protected $table = 'brands';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $appends = ['active'];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function getActiveAttribute(){
        return $this->getAttributeValue('deleted_at') == null ? true : false;
    }

    public function advertisements(){
        return $this->hasMany(Advertisement::class,'brand_id','id');
    }

}