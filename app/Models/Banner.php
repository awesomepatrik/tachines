<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory;

    protected $table = 'banners';
    protected $guarded = [];
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $appends = ['total_banners','active'];


    public function getTotalBannersAttribute(){
        return $this->hasMany(User::class,'id','user_id')->count();
    }

    public function dealer()
    {
        return $this->hasOne(User::class,'id', 'user_id');
    }

    public function position(){
        return $this->hasOne(BannerPosition::class, 'id','position_id');
    }

    public function getActiveAttribute(){
        return is_null($this->getAttributeValue('deleted_at')) ? true: false;
    }
}
