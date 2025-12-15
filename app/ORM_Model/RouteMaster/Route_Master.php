<?php

namespace App\ORM_Model\RouteMaster;

use Illuminate\Database\Eloquent\Model;

class Route_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Route_Master';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Route_Id',
        'Depo_No',
        'Route_Km',
        'Route_Name',
        'Route_Para1',
        'Route_Para2',
        'Route_Para3',
        'Created_By',
        'Created_Date',
        'Modified_By',
        'Modified_Date',
        'Flag'
    ];
}
