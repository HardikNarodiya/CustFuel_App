<?php

namespace App\ORM_Model\ProductDetail;

use Illuminate\Database\Eloquent\Model;

class Product_Detail extends Model
{
    public $timestamps = false;

    protected $table = 'Product_Detail';

    protected $fillable = [
        'Product_No',
        'Product_SAP_Code',
        'Product_Name',
        'Product_Unit',
        'Product_Type',
        'Product_Color',
        'Created_By',
        'Created_Date'
    ];
}
