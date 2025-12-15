<?php

namespace App\ORM_Model\SyncRecord;

use Illuminate\Database\Eloquent\Model;

class Sync_Record extends Model
{
    public $timestamps = false;

    protected $table = 'Sync_Record';

    protected $fillable = [
        'Sid',
        'Source_SiteId',
        'Record_Type',
        'Vehicle_No',
        'Dest_SiteId',
        'Sync',
        'ReceivedDate',
        'Op_Type',
        'Para1',
        'Para2'
    ];
}
