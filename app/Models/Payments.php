<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Awobaz\Compoships\Compoships;
use App\Models\PaymentPackage;

class Payments extends Model 
{

    protected $table = 'payments';
    public $timestamps = true;
    protected $guarded = []; 

    use SoftDeletes;
    use Compoships;

    protected $dates = ['deleted_at'];

    public function package()
    {
        return $this->hasOne(PaymentPackage::class, ['id'], ['package_type']);
    }

}