<?php

namespace App\ORM_Model\UserHistory;

use Illuminate\Database\Eloquent\Model;

class User_History extends Model
{
    public $timestamps = false;

    protected $table = 'User_History';

    protected $fillable = [
        'id',
        'Login_Id',
        'Date_Time'
    ];
}
