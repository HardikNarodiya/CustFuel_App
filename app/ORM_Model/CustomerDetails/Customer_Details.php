<?php

namespace App\ORM_Model\CustomerDetails;

use Illuminate\Database\Eloquent\Model;

class Customer_Details extends Model
{
    public $timestamps = false;

    protected $table = 'Customer_Details';

    protected $fillable = [
        'id',
        'Sid',
        'Customer_No',
        'Customer_Name',
        'Mobile_No',
        'Email',
        'Field_Name',
        'Discount_Jsonb',
        'Opening_Balance', //credit limit  (use value upto)(we have decided on 11122024)
        'Customer_Type',
        'Country',
        'Address',
        'Company_Register_No',
        'Customer_Amount', // it means customer's current balance (we have decided on 11122024)
        'Payment_Currency', // 1-> ZMW, 2 -> USD, 3 -> RWF , Printing RS in Customer Balance Report when Not Available for any customer
        'Status', // Fix InActive and Active 
        'Flag',
        'Customer_Jsonb',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Data1',
        'Data2',
        'Data3',
        'Ismducustomer' //default 0 =>Karan_customer, 1 =>Mdu_Customer

        //Here Now swap values in data base in columns(22032025)
        //multiply Opening Balance with (-1) and store it into Customer_Amount column 
        //store credit limit into Opening_Balance
    ];
}
