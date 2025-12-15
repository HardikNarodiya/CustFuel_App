<?php

namespace App\ORM_Model\TankChart;

use Illuminate\Database\Eloquent\Model;

class Tank_Chart extends Model
{
    public $timestamps = false;

    protected $table = 'Tank_Chart';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Tank_No',
        'Tank_Height',
        'Tank_Volume',
        'Tank_Chart',
        'Flag',
        'Create_By',
        'Create_Date'
    ];
}
