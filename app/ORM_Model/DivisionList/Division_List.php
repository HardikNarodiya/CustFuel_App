<?php

namespace App\ORM_Model\DivisionList;

use Illuminate\Database\Eloquent\Model;

class Division_List extends Model
{
    public $timestamps = false;

    protected $table = 'Division_List';
    protected $fillable = [
        'State_Id',
        'Division_Name',
        'Division_Code'
    ];
}
