<?php

namespace App\ORM_Model\DayEndTotalizer;

use Illuminate\Database\Eloquent\Model;

class DayEnd_Totalizer extends Model
{
    public $timestamps = false;

    protected $table = 'DayEnd_Totalizer';
    protected $fillable = [
        'id',
        'Sid',
        'Site_Id',
        'Day_Id',
        'Pump_No',
        'Nozzle_No',
        'Start_TOT',
        'End_TOT',
        'Para1',
        'Para2'
    ];
}
