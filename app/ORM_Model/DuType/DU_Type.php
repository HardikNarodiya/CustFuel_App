<?php

namespace App\ORM_Model\DuType;

use Illuminate\Database\Eloquent\Model;

class DU_Type extends Model
{
    public $timestamps = false;

    protected $table = 'DU_Type';
    protected $fillable = [
        'id',
        'Dispenser_Id',
        'Dispenser_Type'
    ];
}
