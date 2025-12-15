<?php

namespace App\ORM_Model\ZoneList;

use App\ORM_Model\CountryList\Country_List;
use App\ORM_Model\StateList\State_List;
use Illuminate\Database\Eloquent\Model;

class Zone_List extends Model
{
    public $timestamps = false;

    protected $table = 'Zone_List';

    protected $fillable = [
        'Country_Id',
        'Zone_Name',
        'Zone_Code'
    ];

    // function country()
    // {
    //     return $this->belongsTo(Country_List::class, 'Country_Id', 'id');
    // }

    // function states()
    // {
    //     return $this->hasMany(State_List::class, 'Zone_Id', 'id');
    // }
}
