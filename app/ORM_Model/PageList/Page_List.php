<?php

namespace App\ORM_Model\PageList;

use Illuminate\Database\Eloquent\Model;

class Page_List extends Model
{
    public $timestamps = false;

    protected $table = 'Page_List';

    protected $fillable = [
        'Permission_Name',
        'Path_Name',
        'Menu_Name',
        'Page_Description',
        'Create_By',
        'Create_Date'
    ];
}
