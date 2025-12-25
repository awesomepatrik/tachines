<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model 
{

    protected $table = 'messages';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $hidden = [
        'created_at', 'updated_at',''
    ];

    public function from(){
        return $this->hasOne(User::class,'id','from')->select('id','name','email');
    }

}