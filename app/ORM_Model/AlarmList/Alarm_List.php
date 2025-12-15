<?php

namespace App\ORM_Model\AlarmList;

use Illuminate\Database\Eloquent\Model;

class Alarm_List extends Model
{
    public $timestamps = false;

    protected $table = 'Alarm_List';
    protected $fillable = [
        'Sid',
        'Alarm_Id',
        'Site_Id',
        'Date',
        'Discription',
        'Type',
        'Prameter',
        'Bit_System',
        'Is_clear',
        'Clear_Time',
        'ACK_By',
        'ACK_Time',
        'Is_Ack',
        'Priority',
        'UID',
        'DeviceId',
        'DeviceType',
        'Device',
        'Alarm_Enable',
        'Action',
        'Alarm_Value',
        'ReceivedDate',
        'SummaryDate'
    ];
}
