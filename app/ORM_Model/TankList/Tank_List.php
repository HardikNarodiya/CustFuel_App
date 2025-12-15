<?php

namespace App\ORM_Model\TankList;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tank_List extends Model
{
    use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Tank_List';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Tank_No',
        'Product_No',
        'Capacity',
        'Gauge_Id',
        'Height',
        'Overflow_Capacity',
        'Min_Capacity',
        'Max_Capacity',
        'Water',
        'Suncation',
        'Initial_Volume',
        'FCS_Update',
        'Send_Config',
        'Density_Float',
        'Water_Float',
        'Probe_Type',
        'Probe_Address',
        'Probe_Offset',
        'Water_Offset',
        'Tank_Dia',
        'Delivery_Delay',
        'High_Water',
        'Tank_Status',
        'IsWater_Float',
        'Enable',
        'Low_Product',
        'High_Volume'
    ];
}
