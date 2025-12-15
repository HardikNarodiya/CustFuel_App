<?php

namespace App\ORM_Model\Deliverydata_Manual;

use Illuminate\Database\Eloquent\Model;

class Deliverydata_Manual extends Model
{


    public $timestamps = false;

    protected $table = 'Deliverydata_Manual';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Delivery_Id',
        'Tank_No',
        'Product_No',
        'Start_Time',
        'End_Time',
        'Start_Volume', //Open_Stock
        'End_Volume', //Close_Stock
        'Net_Volume', //Received_Qty
        'Invoice_No',
        'Invoice_Date',
        'Invoice_Qty', //Offloading_Qty
        'Status', //  0 - add, 1 - added, 2 - pending (sent for approval) ,  3 - deleted, 4 - (after approved)
        'Go_Status', // 0 = start decantation,1 = end decantation
        'Transaporter_Code',
        'Transaporter_Name',
        'Truck_No',
        'Driver_Name',
        'Product_SAP_Code',
        'Sys_Gen_Time',
        'Start_Tc_Volume',
        'Start_Height', //Open_Dip
        'Start_Water_Vol',
        'Start_Water_Height',
        'Start_Temp',
        'End_Tc_Volume',
        'End_Height', //Close_Dip
        'End_Water_Vol',
        'End_Water_Height',
        'End_Temp',
        'Density_Valid',
        'Density_Actual',
        'Density_At15deg',
        'Invoice_Density',
        'Location_Name',
        'Compartment_Nos',
        'Manual_Density',
        'Manual_Qty',
        'Para1', //Add Remark Modification Offloading
        'Para2', //add supervisor name in para2 column
        'Create_Date',
        'Create_By',
        'Modified_By',
        'Modified_Date',
        'Meter_No',
        'Meter_Start',
        'Meter_End',
        'Meter_Offloaded_Qty',
        'image',
        'extra' // json field for compartment data (in both auto and manual)
    ];
}
