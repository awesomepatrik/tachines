<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserRole extends Model 
{

    protected $table = 'user_roles';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

}