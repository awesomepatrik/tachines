<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryDetail extends Model 
{

    protected $table = 'category_detail';
    protected $guarded = [];
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

}