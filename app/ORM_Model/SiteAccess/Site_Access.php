<?php

namespace App\ORM_Model\SiteAccess;

use Illuminate\Database\Eloquent\Model;

class Site_Access extends Model
{
    public $timestamps = false;

    protected $table = 'Site_Access';

    protected $fillable = [
        'User_Id',
        'Sid'
    ];
}
