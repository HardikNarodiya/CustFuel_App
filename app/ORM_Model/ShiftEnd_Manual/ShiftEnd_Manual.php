<?php

namespace App\ORM_Model\ShiftEnd_Manual;

use Illuminate\Database\Eloquent\Model;

class ShiftEnd_Manual extends Model
{
    public $timestamps = false;

    protected $table = 'ShiftEnd_Manual';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Shift_Id',
        'Shift_No', //Shift_No change according to current date and per during day increment otherwise start from 1
        'Open_Time',
        'Close_Time',
        'Status',  //0 for open shift, 1 for close shift
        'Pump_Json',
        'Tank_Json',
        'DSM_Deposit_Json',
        'Para1',
        'Para2',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'ShiftStatus', // it indicates that FINAL status of Shift (1=>Close or 0=>Open)(07022025)
        'Shift_Json', //where we can store details of shift such as (pump,tank,credit,card,cash,offloading,balancing)(07022025)
        'ExtraJson',
        'isShiftVerified' // this is specially set for tallydata (it is work like when shiftdata is verified it should be update 1 and it will visible in tally data)
                        // 2 - after approval in finance approve
    ];  
}
