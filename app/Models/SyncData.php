<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SyncData extends Model 
{

    protected $guarded = [];
    protected $table = 'sync_data';
    public $timestamps = true;

    protected $appends = [
        'total_xml', 'total_ads', 'sync_status'
    ];

    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function dealer()
    {
        return $this->hasOne(User::class,'id', 'user_id');
    }

    public function frequency()
    {
        return $this->hasOne(CronFrequency::class, 'id', 'cron_id');
    }

    public function getTotalXmlAttribute(){
        return $this->hasMany(User::class,'id','user_id')->count();
    }


    public function getTotalAdsAttribute(){
        return $this->hasMany(Advertisement::class, 'user_id', 'user_id')
            ->where('auto', 1)
            ->orWhere(function($query) {
                $query->where(['auto' => 0],['paid' => 1])
                    ->whereHas('payment', function($q){
                        $q->where('expired', 0);
                    });
            })->count();
    }

    public function getSyncStatusAttribute(){
        return $this->hasMany(Advertisement::class, 'user_id', 'user_id')->count() > 0 ? 'Synced' : '';
    }

}