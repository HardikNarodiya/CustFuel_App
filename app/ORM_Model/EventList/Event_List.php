<?php

namespace App\ORM_Model\EventList;

use Illuminate\Database\Eloquent\Model;

class Event_List extends Model
{
    public $timestamps = false;

    protected $table = 'Event_List';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Event_Id',
        'Date_Time',
        'Event_Type',
        'Device_Id',
        'Device_Type',
        'Description'
    ];
}
