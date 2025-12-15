<?php

namespace App\ORM_Model\StampingEvent;

use Illuminate\Database\Eloquent\Model;

class Stamping_Event extends Model
{
    public $timestamps = false;
    protected $table = 'Stamping_Event';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'DU_No',
        'DU_Make',
        'Dispenser_Type',
        'Last_Stamping_Date',
        'Stamping_Due_Date',
        'Stamping_Amount',
        'IsAdvanceSent',
        'IsROMMSRegistered',
        'Comm_LetterNo_Metrolory',
        'Comm_DateTo_Metrology',
        'AnnualStampingOrRestamping',
        'PESO_Expiry_Date',
        'Updated_Date',
        'Updated_By'
    ];
}
