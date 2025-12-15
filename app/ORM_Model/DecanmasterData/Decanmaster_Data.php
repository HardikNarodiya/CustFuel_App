<?php

namespace App\ORM_Model\DecanmasterData;

use Illuminate\Database\Eloquent\Model;

class Decanmaster_Data extends Model
{
    public $timestamps = false;

    protected $table = 'Decanmaster_Data';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Product_No',
        'Product_Name',
        'Start_Time',
        'End_Time',
        'Start_Height',
        'Start_Volume',
        'End_Height',
        'End_Volume',
        'Status',
        'Create_Date',
        'Create_By'
    ];
}
