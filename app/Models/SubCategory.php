<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubCategory extends Model 
{

    protected $table = 'subcategories';
    protected $guarded = [];

    protected $hidden= [
        'category_id'
    ];

    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function category()
    {
        return $this->hasOne('App\Models\Category', 'category_id');
    }

}