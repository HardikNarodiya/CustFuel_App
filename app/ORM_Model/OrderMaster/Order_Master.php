<?php

namespace App\ORM_Model\OrderMaster;

use Illuminate\Database\Eloquent\Model;

class Order_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Order_Master';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Order_No',
        'Custid', //Save value of Customer Id
        'User_Id', //Save value of Authorized Person Id
        'Product_No',
        'Product_Name',
        'Volume',
        'Amount',
        'FuelAmount',
        'Cust_Price',
        'OTP',
        // 'Driver_Details',
        "Vehicle_No",
        'Driver_Name',
        'Driver_No',
        'Reference_No',
        'Flag',  //ord_flag = 0 pending ,1 completed, 3 cancel
        'Status', //ord_status = 0
        'Order_Json',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Data1', // Store Actual Fueled Qty (By Fuelling Over API Or Manual Trx)
        'Data2', // Store Auto Cancel Detail By Cron job
        'Data3', //store "Receipt_no" from manual trx function
    ];
}
