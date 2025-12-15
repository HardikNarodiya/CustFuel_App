<?php

namespace App\ORM_Model\ProductList;

use App\ORM_Model\PriceChange\Price_Change;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product_List extends Model
{
    use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Product_List';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'Product_No',
        'Product_SAP_Code',
        // 'Global_Id',
        'Product_Name',
        'Product_Unit',
        'Product_Type',
        'Product_Color',
        'Reorder_Level',
        'Price',
        'FCS_Update',
        'Send_Config',
        'Erp_Price'
    ];

    public function latestprice()
    {
        return $this->hasMany(Price_Change::class, 'Product_No', 'Product_No');
    }
}
