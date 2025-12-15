<?php

namespace App\ORM_Model\AuditTrails;

use Illuminate\Database\Eloquent\Model;

class Audit_Trails extends Model
{
    public $timestamps = false;

    protected $table = 'Audit_Trails';

    protected $fillable = [
        'Sid',
        'Audit_Id',
        'Site_Id',
        'Module',
        'Operation',
        'Date_Time',
        'Created_By',
        'Created_Date',
        'Old_Value',
        'New_Value',
        'Extra', //jsonb column
        'Remarks' // added while modifying paramaters
    ];
}
