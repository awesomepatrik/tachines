<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentType extends Model 
{

    protected $table = 'payment_type';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

}