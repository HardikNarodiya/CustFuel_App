<?php

namespace App\ORM_Model\TallyData;

use Illuminate\Database\Eloquent\Model;

class Tally_Data extends Model
{
    public $timestamps = false;

    protected $table = 'Tally_Data';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Date',
        'MOP',
        'Invoice_No',
        'Create_By',
        'Create_Date',
        'Tallyjson',
        'Shift',
        'Shift_Id'
    ];
}
