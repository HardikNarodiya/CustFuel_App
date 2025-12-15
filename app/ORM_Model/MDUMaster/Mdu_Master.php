<?php

namespace App\ORM_Model\MDUMaster;

use Illuminate\Database\Eloquent\Model;

class Mdu_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Mdu_Master'; //Bowser
    protected $fillable = [
        'id',
        'Mdu_No',
        'Supplypoint',
        'Product_No',
        'Product_Name',
        'Country_Id',
        'Country',
        'Address',
        'Minmumordervolume',
        'Netvolume',
        'Capacity',
        'Unitprice',
        'Latitude',
        'Longitude',
        'Createdate',
        'Mdu_Json',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Data1',
        'Data2',
        'Data3',
        'Data4',
        'Data5',
        'DName',        // Store Driver name
        'DMobileNo',    // Store Driver Mob_no
        'DEmail',       // Store Driver Email
        'DOTP'          // Store OTP For Driver
    ];
}
