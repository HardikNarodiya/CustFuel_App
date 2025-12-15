<?php

namespace App\ORM_Model\ParaConfig;

use Illuminate\Database\Eloquent\Model;

class Para_Config extends Model
{
    public $timestamps = false;

    protected $table = 'Para_Config';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Module', //SupplyPoint,MoneyExchange
        'Para_Text',
        'Para_Value',
        'Create_By',
        'Create_Date'
    ];
}
