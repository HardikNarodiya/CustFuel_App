<?php

namespace App\ORM_Model\PumpType;

use Illuminate\Database\Eloquent\Model;

class Pump_Type extends Model
{
    public $timestamps = false;

    protected $table = 'Pump_Type';

    protected $fillable = [
        'Pump_Id',
        'Pump_Type'
    ];
}
