<?php

namespace App\ORM_Model\ShiftDataList;

use Illuminate\Database\Eloquent\Model;

class ShiftData_List extends Model
{
    public $timestamps = false;

    protected $table = 'ShiftData_Deposit';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Shift_Id',
        'Shift_Date',
        'shiftjson',
        'Created_By',
        'Created_Date'
    ];
}
