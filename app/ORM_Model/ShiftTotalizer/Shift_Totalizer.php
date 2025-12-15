<?php

namespace App\ORM_Model\ShiftTotalizer;

use Illuminate\Database\Eloquent\Model;

class Shift_Totalizer extends Model
{
    public $timestamps = false;

    protected $table = 'Shift_Totalizer';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Record_Id',
        'Record_Time',
        'DU_No',
        'Pump_No',
        'Nozzle_No',
        'Start_Meter',
        'Start_Valid',
        'End_Meter',
        'End_Valid',
        'Para1',
        'Para2'
    ];
}
