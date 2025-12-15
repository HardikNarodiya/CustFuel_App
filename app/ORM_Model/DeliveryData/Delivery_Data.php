<?php

namespace App\ORM_Model\DeliveryData;

use Illuminate\Database\Eloquent\Model;

class Delivery_Data extends Model
{
    public $timestamps = false;

    protected $table = 'Delivery_Data';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'Delivery_Id',
        'Tank_No',
        'Product_No',
        'Start_Time',
        'End_Time',
        'Sys_Gen_Time',
        'Start_Volume',
        'Start_Tc_Volume',
        'Start_Height',
        'Start_Water_Vol',
        'Start_Water_Height',
        'Start_Temp',
        'End_Volume',
        'End_Tc_Volume',
        'End_Height',
        'End_Water_Vol',
        'End_Water_Height',
        'End_Temp',
        'Density_Valid',
        'Density_Actual',
        'Density_At15deg',
        'Net_Volume',
        'Status',
        'Invoice_No',
        'Invoice_Date',
        'Invoice_Qty',
        'Invoice_Density',
        'Location_Name',
        'Transaporter_Code',
        'Transaporter_Name',
        'Truck_No',
        'Compartment_Nos',
        'Manual_Density',
        'Manual_Qty',
        'Para1',
        'Para2',
        'ReceivedDate',
        'SummaryDate'
    ];
}
