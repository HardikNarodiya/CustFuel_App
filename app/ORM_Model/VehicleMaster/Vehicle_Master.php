<?php

namespace App\ORM_Model\VehicleMaster;

use Illuminate\Database\Eloquent\Model;

class Vehicle_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Vehicle_Master';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Vehicle_No',
        'Depo_No',
        'Make',
        'Model_No',
        'Chessis_No',
        'Tank_Capacity',
        'Product',
        'Tag_No',
        'LastOdometer',
        'Created_By',
        'Created_Date',
        'Modified_By',
        'Modified_Date',
        'Flag'
    ];
}
