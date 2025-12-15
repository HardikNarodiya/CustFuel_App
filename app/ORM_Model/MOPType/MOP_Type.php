<?php

namespace App\ORM_Model\MOPType;

use Illuminate\Database\Eloquent\Model;

class MOP_Type extends Model
{
    public $timestamps = false;

    protected  $table = 'MOP_Type';

    protected $fillable = [
        'Type_Id',
        'Type_Name'
    ];
}
