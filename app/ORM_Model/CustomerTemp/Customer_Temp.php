<?php

namespace App\ORM_Model\CustomerTemp;

use Illuminate\Database\Eloquent\Model;

class Customer_Temp extends Model
{
    public $timestamps = false;

    protected $table = 'Customer_Temp';
    protected $fillable = [
        'Name',
        'Mobile_No',
        'Email',
        'OTP',
        'Flag',
        'Status',
        'Isapprove', //0=>pending,1=>registration_done,2=>approved,3=>Rejected
        'Cust_Type',
        'Cust_Json1', // customer details
        'Cust_Json2', // store image paths
        'Json',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Data1',
        'Data2',
        'Data3',
        'Data4',
        'Data5',
    ];
}
