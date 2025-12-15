<?php

namespace App\ORM_Model\Customer_Ledger;

use Illuminate\Database\Eloquent\Model;

class Customer_Ledger extends Model
{
    public $timestamps = false;

    protected $table = 'Customer_Ledger';
    protected $fillable = [
        'Custid',
        'EntryType',
        'DateTime',
        'Ref_No',
        'Opening_bal',
        'Closing_bal',
        'Amount',
        'Vehicle_No',
        'Flag',
        'Create_By',
        'Create_Date',
        'Json',
        'Extra1', //Store value of customer_amount of customer
        'Extra2',
        'Modified_By',
        'Modified_Date',
    ];
}
