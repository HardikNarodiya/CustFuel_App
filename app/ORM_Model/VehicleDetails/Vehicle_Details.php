<?php

namespace App\ORM_Model\VehicleDetails;

use Illuminate\Database\Eloquent\Model;

class Vehicle_Details extends Model
{
    public $timestamps = false;

    protected $table = 'Vehicle_Details';

    protected $fillable = [
        'id',
        'Custid',
        'Vehicle_No',
        'Driver_Name',
        'Driver_No',
        'Vehicle_Json',
        'Create_By',
        'Create_Date',
        'Capacity',
        'Asset_latitude',
        'Asset_longitude',
    ];
}
