<?php

namespace App\ORM_Model\CustomerPayment;

use Illuminate\Database\Eloquent\Model;

class Customer_Payment extends Model
{
    public $timestamps = false;

    protected $table = 'Customer_Payment';
    protected $fillable = [
        'Custid',
        'Method',
        'Ref_No',
        'Pay_Date',
        'Description',
        'Amount',
        'Image',
        'Remark',
        'Status',
        'Flag',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Json',
        'Data1', //Payment_Currency
        'Data2', //Customer_Currnecy
    ];
}
