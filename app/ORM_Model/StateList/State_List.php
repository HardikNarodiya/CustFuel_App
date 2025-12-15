<?php

namespace App\ORM_Model\StateList;

use App\ORM_Model\DistrictList\District_List;
use App\ORM_Model\ZoneList\Zone_List;
use Illuminate\Database\Eloquent\Model;

class State_List extends Model
{
    public $timestamps = false;

    protected $table = 'State_List';

    protected $fillable = [
        'Zone_Id',
        'State_Name',
        'State_Code'
    ];

    // function zone()
    // {
    //     return $this->belongsTo(Zone_List::class, 'Zone_Id', 'id');
    // }

    function districts()
    {
        return $this->hasMany(District_List::class, 'State_Id', 'id');
    }
}
