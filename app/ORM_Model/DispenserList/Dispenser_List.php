<?php

namespace App\ORM_Model\DispenserList;

use App\ORM_Model\NozzleList\Nozzle_List;
use App\ORM_Model\PumpList\Pump_List;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dispenser_List extends Model
{
    // use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Dispenser_List';
    protected $fillable = [
        'Sid',
        'DU_No',
        'DU_Make',
        'DU_Serial_No',
        'OnWire',
        'Model_No',
        'Site_Id',
        'Status',
        'Power_Id',
        'Power_Status',
        'Power_Time',
        'FCS_Update',
        'Send_Config',
        'COPT_Status',
        'COPT_Time',
        'COPT_Version',
        'Comm_Type',
        'Gateway_Version',
        'Module_Address',
        'Module_Version',
        'Module_Status',
        'Para1',
        'Para2',
        'Last_Stamping_Date',
        'Stamping_Due_Date',
        'Stamping_Amount',
        'IsAdvanceSent',
        'IsROMMSRegistered',
        'Comm_LetterNo_Metrolory',
        'Comm_DateTo_Metrology',
        'AnnualStampingOrRestamping',
        'PESO_Expiry_Date'
    ];

    function pumps()
    {
        return $this->hasMany(Pump_List::class, 'DU_Id', 'id');
    }

    // function nozzles()
    // {
    //     return $this->hasMany(Nozzle_List::class, 'DU_Id', 'id');
    // }
}
