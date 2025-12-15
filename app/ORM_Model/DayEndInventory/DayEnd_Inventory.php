<?php

namespace App\ORM_Model\DayEndInventory;

use Illuminate\Database\Eloquent\Model;

class DayEnd_Inventory extends Model
{
    public $timestamps = false;

    protected $table = 'DayEnd_Inventory';
    protected $fillable = [
        'id',
        'Sid',
        'Site_Id',
        'Day_Id',
        'Tank_No',
        'Tank_No',
        'Start_Volume',
        'Start_TCVolume',
        'Start_Ullage',
        'Start_Height',
        'Start_Water',
        'Start_WaterHeight',
        'Start_Temp',
        'End_Volume',
        'End_TCVolume',
        'End_Ullage',
        'End_Height',
        'End_Water',
        'End_WaterHeight',
        'End_Temp',
        'Para1',
        'Para2'
    ];
}
