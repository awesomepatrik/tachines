<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Advertisement;

class Favorite extends Model
{

    protected $guarded = [];
    protected $table = 'favorites';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $hidden = ['deleted_at'];

    public function advertisements()
    {
        return $this->hasOne(Advertisement::class, 'id', 'advertisement_id')->select(
            'id',
            'category_id',
            'brand_id',
            'opbygning',
            'currency_id',
            'year',
            'mileage',
            'weight',
            'model',
            'stelnr',
            'refnr',
            'aksel',
            'price',
            'description',
            'slug',
            'user_id',
            'deleted_at',
            'slug'
        );
    }
}
