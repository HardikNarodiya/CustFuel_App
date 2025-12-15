<?php

namespace App\ORM_Model\ShiftInventory;

use Illuminate\Database\Eloquent\Model;

class Shift_Inventory extends Model
{
    public $timestamps = false;

    protected $table = 'Shift_Inventory';

    protected $fillable = [
        'Tank_No',
        'Sid',
        'Site_Id',
        'Record_Type',
        'Record_Id',
        'Record_Time',
        'Tank_No',
        'Start_Volume',
        'Start_TcVolume',
        'Start_Ullage',
        'Start_Height',
        'Start_Water_Vol',
        'Start_Water_Height',
        'Start_Temp',
        'Start_Density_Valid',
        'Start_Density_Actual',
        'Start_Density_At15Deg',
        'Start_Data_Valid',
        'End_Volume',
        'End_TcVolume',
        'End_Ullage',
        'End_Height',
        'End_Water_Vol',
        'End_Water_Height',
        'End_Temp',
        'End_Density_Valid',
        'End_Density_actual',
        'End_Density_At15Deg',
        'End_Data_Valid',
        'Para1',
        'Para2'
    ];
}
