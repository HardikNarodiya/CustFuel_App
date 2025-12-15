<?php

namespace App\ORM_Model\ItemList;

use Illuminate\Database\Eloquent\Model;

class Item_List extends Model
{
    public $timestamps = false;

    protected $table = 'Item_List';

    protected $fillable = [
        'id',
        'Global_Id',
        'Item_Name',
        'SAP_Code',
        'Loyalty_Code',
        'Long_Text',
        'Short_Text',
        'Unit',
        'Type',
        'Unit_Price1',
        'Unit_Price2',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date'
    ];
}
