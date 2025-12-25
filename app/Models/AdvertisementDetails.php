<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Awobaz\Compoships\Compoships;

class AdvertisementDetails extends Model 
{

    protected $table = 'advertisement_details';
    protected $guarded = [];

    protected $hidden = [
        'advertisement_id',
        'category_detail_id'
    ];

    public $timestamps = true;

    use SoftDeletes;
    use Compoships;

    protected $dates = ['deleted_at'];

    public function category()
    {
        return $this->hasOne('App\Models\CategoryDetail', 'category_detail_id');
    }

    public function getLabelAttribute($value){
        switch(strtolower(trim($value)) ){
            case 'akseltryk_for':
                return 'Akseltryk';
                break;
            default:
                return $value;
                break;
        }
    }

    public function getValueAttribute($value){


        switch(strtolower(trim($this->label)) ){
            case 'km':
                $value =  $value . ' km';
                break;
            case 'lastevne':
                $value = $value . ' kg';
                break;
            case 'totalvaegt':
                $value = $value . ' kg';
                break;
            case 'akselafstand':
                if(strpos($value,'mm')){
                    $value = str_replace('mm','',$value);
                    $value = $value / 10 . ' cm';
                }else{
                    $value = $value . ' cm';
                }

                break;
            case 'akseltryk_for':
                $value = $value . ' kg';
                break;
            case 'tank_liter':
                $value = $value . ' L';
                break;
            default:
                break;
        }

        if($value == 1
            && strtolower(trim($this->label) != 'tank_antal')
        ) $value = '✓';

        return $value;
    }

}