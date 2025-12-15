<?php

namespace App\ORM_Model\Inventory;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    public $timestamps = false;

    protected $table = 'Inventory';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Inventory_Date',
        'Tank_No',
        'Volume',
        'TCVolume',
        'Ullage',
        'Height',
        'Temperature',
        'Water',
        'Water_Height',
        'Density_Status',
        'DensityActual',
        'DensityAt15Deg',
        'Received_Date'
    ];
}
