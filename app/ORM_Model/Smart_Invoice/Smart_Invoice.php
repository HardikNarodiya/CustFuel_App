<?php

namespace App\ORM_Model\Smart_Invoice;

use Illuminate\Database\Eloquent\Model;

class Smart_Invoice extends Model
{
    public $timestamps = false;

    protected $table = 'Smart_Invoice';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Transaction_Id',
        'Cust_Tpin',
        'Invoice_no',
        'Flag',
        'Request_json',
        'Response_json',
        'Json',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Data1',
        'Data2',
        'Data3',
    ];
}
