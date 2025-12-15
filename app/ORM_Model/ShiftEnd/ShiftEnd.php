<?php

namespace App\ORM_Model\ShiftEnd;

use Illuminate\Database\Eloquent\Model;

class ShiftEnd extends Model
{
    public $timestamps = false;

    protected $table = 'ShiftEnd';

    protected $fillable = [
        'id',
        'Sid',
        'Site_Id',
        'Shift_Id',
        'Open_Time',
        'Close_Time',
        'Status',
        'Para1',
        'Para2',
        'ReceivedDate',
        'SummaryDate'
    ];
}
