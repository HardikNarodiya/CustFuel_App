<?php

namespace App\ORM_Model\UserRole;

use Illuminate\Database\Eloquent\Model;

class User_Role extends Model
{
    public $timestamps = false;

    protected $table = 'User_Role';

    protected $fillable = [
        'id',
        'Role_Id',
        'Role_Name',
        'Discription',
        'Page_Access'
    ];
}
