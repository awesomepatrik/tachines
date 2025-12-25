<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Awobaz\Compoships\Compoships;

use App\Models\AdvertisementDetails;
use App\Models\CategoryDetail;

class AdvertisementCategory extends Model
{

    protected $table = 'advertisement_categories';
    protected  $guarded = [];

    protected $hidden = [
        'advertisement_id',
        'category_detail_id'
    ];

    public $timestamps = true;

    use SoftDeletes;
    use Compoships;

    protected $dates = ['deleted_at'];

    public function category_details()
    {
        return $this->hasOne(CategoryDetail::class, 'id', 'category_detail_id')->select('id', 'name');
    }

    public function advertisment_details()
    {
        return $this->hasMany(AdvertisementDetails::class, ['advertisement_id', 'category_detail_id'], ['advertisement_id', 'category_detail_id'])
        ->select('id', 'advertisement_id', 'category_detail_id', 'label', 'value');
    }
}
