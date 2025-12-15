<?php

namespace App\ORM_Model\NozzleList;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nozzle_List extends Model
{
    use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Nozzle_List';

    protected $fillable = [
        'Sid',
        'Nozzle_No',
        'Site_Id',
        'DU_No',
        'Pump_Id',
        'Pump_No',
        'Product_No',
        'Pump_Product_No',
        'Tank_No',
        'Tank_No2',
        'Physical_Id',
        'FCS_Update',
        'Send_Config',
        'UID',
        'Date'
    ];

    public function pump()
    {
        return $this->belongsTo(Nozzle_List::class, 'Pump_Id', 'id');
    }
}
