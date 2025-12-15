<?php

namespace App\ORM_Model\DriverMaster;

use Illuminate\Database\Eloquent\Model;

class Driver_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Driver_Master';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Route_Id',
        'Driver_Id',
        'Name',
        'DepotNo',
        'MobileNo',
        'Created_By',
        'Created_Date',
        'Modified_By',
        'Modified_Date',
        'Flag'
    ];
}
