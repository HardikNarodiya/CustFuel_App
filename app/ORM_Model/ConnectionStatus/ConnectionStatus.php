<?php

namespace App\ORM_Model\ConnectionStatus;

use Illuminate\Database\Eloquent\Model;

class ConnectionStatus extends Model
{
    public $timestamps = false;

    protected $table = 'ConnectionStatus';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Status',
        'lastConnection',
        'Device_Status',
        'Ip_Address',
        'Eod_Date1', //India_time(Current)
        'Eod_Date2'
    ];
}
