<?php

namespace App\ORM_Model\Transactions;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    public $timestamps = false;

    protected $table = 'Transactions';

    protected $fillable = [
        'Transaction_Id',
        'Sid',
        'Site_Id',
        'Transaction_Date',
        'Pump_Id',
        'Pump_No',
        'Nozzle_No',
        'Product_Name',
        'Unit_Price',
        'Volume',
        'Amount',
        'Start_Totalizer',
        'End_Totalizer',
        'MOP',
        'Card_No',
        'Carrier_Id',
        'Receipt',
        'DSM_No',
        'Remark',
        'Send_SMS',
        'Token',
        'IsPrinted',
        'Preset_Type',
        'Preset_Value',
        'Clear_Time',
        'Vehicle_No',
        'Depo_No',     //(Credit=>Order No )(Card=>machine type(FNB,TING))
        'Driver_Id',   //Driver Name
        'Route_Id',    //Cust. No
        'Route_Id2',    //DSM Name
        'Route_Id3',    //Cust. Name
        'Tag_Id',       //Tag No
        'Odometer',    //Order Qty
        'Previous_Odometer', //Store actual Odometer value from order completed
        'Mobile_No',
        'Vat_Amount',
        'Sale_Tax',
        'Pure_Volume',
        '2T_Volume',
        'Printer_No',
        'Vehicle_Type',
        'Tank_No',
        'MOP_Para1',    // DiscountSlipNo
        'MOP_Para2',    //Set Auto If CASH Generate After ShiftReading Save
        'MOP_Para3',    //store Order IsLocal(Relcon's) or Karan's (1=>local, 2=>karan) (28022025)(Gaurav)
        'MOP_Para4',
        'MOP_Para5',
        'MOP_Para6',
        'Start_Time', //When update query call set current date in start_Time
        'Discount_Schema',
        'Discount_Type',
        'Discount_Name',
        'Discount_Value', //Store Customer Discount value while store credit trx from every flow(27092025)(Gaurav)
        'ReceivedDate',
        'SummaryDate',
        'Shift_Id',
        'isShiftVerified' // this is specially set for tallydata (it is work like when shiftdata is verified it should be update  1 and trx data will visible in tally data)
    ];
}
