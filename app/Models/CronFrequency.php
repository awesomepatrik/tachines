<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CronFrequency extends Model 
{

    protected $table = 'cron_frequencies';
    protected $guarded =[];
    protected $hidden = [
        'created_at', 'updated_at', 'deleted_at'
    ];
    protected $appends = [
        'value'
    ];

    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function getValueAttribute(){
        return $this->getAttributeValue('frequency');
    }
}