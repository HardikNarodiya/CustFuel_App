<?php

namespace App\ORM_Model\DayEnd;

use Illuminate\Database\Eloquent\Model;

class Dayend extends Model
{
    public $timestamps = false;

    protected $table = 'DayEnd';
    protected $fillable = [
        'id',
        'Sid',
        'Site_Id',
        'Day_Id',
        'Open_Time',
        'Close_Time',
        'Status',
        'Para1',
        'Para2',
        'ReceivedDate',
        'SummaryDate'
    ];
}
