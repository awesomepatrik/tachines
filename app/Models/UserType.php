<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserType extends Model 
{
    protected $guarded = [];
    protected $table = 'user_types';
    protected $hidden =[
        'created_at',
        'updated_at'
    ];
    public $timestamps = true;

    public function roles()
    {
        return $this->hasMany('App\Models\UserRole', 'user_type_id');
    }

    public function dealers(){
        return $this->hasMany(User::class,'type','id');
    }

}