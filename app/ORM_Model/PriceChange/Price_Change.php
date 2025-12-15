<?php

namespace App\ORM_Model\PriceChange;

use Illuminate\Database\Eloquent\Model;

class Price_Change extends Model
{
    public $timestamps = false;

    protected $table = 'Price_Change';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Date_Time',
        'Product_No',
        'Global_Id',
        'New_Price',
        'Old_Price',
        'Status', //status 0 = pending, 1 applied, 2 uploaded(Fcc received), 3 approved by admin
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'ToDate',
        'ROReceiveDate',
        'PriceType', //add flag (0 =>Instant, 1 =>Schedule)
        'Para1',
        'Para2',
        'Erp_Price',
    ];
}
