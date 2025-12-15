<?php

namespace App\ORM_Model\DepoMaster;

use Illuminate\Database\Eloquent\Model;

class Depo_Master extends Model
{
    public $timestamps = false;

    protected $table = 'Depo_Master';
    protected $fillable = [
        'Sid',
        'Site_Id',
        'DepoNo',
        'DepoName',
        'Created_By',
        'Created_Date',
        'Modified_By',
        'Modified_Date'
    ];
}
