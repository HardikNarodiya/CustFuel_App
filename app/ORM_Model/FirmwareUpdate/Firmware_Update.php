<?php

namespace App\ORM_Model\FirmwareUpdate;

use Illuminate\Database\Eloquent\Model;

class Firmware_Update extends Model
{
    // public $timestamps = false;

    protected $table = 'Firmware_Update';
    protected $fillable = [
        'Type',
        'Version',
        'Date',
        'File_Name',
        'Upload_Date'
    ];
}
