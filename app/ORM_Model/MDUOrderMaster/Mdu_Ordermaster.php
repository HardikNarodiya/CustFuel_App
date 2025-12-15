<?php

namespace App\ORM_Model\MDUOrderMaster;

use Illuminate\Database\Eloquent\Model;

class Mdu_Ordermaster extends Model
{
    //  use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Mdu_Ordermaster';
    protected $fillable = [
        'id',
        'Mduid',
        'Mdu_No',
        'Custid',
        'Order_No',
        'User_Id',
        'Product_No',
        'Product_Name',
        'Volume',
        'Amount',
        'FuelAmount',
        'FuelVolume',
        'Cust_Price',
        'OTP',
        'Vehicle_No',
        'Driver_Name',
        'Driver_No',
        'Reference_No',
        'OrderDate',
        'CompleteOrderDate',
        'Flag', //ord_flag = 0 pending ,1 completed, 3 cancel
        'Status', //1 =>Mdu_maped
        'Ismobileorder', // 0 = weborder , 1 = mobileorder
        'Datetime_Slot',
        'Order_Json',
        'Asset_latitude',
        'Asset_longitude',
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
