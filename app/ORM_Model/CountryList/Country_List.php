<?php

namespace App\ORM_Model\CountryList;

use App\ORM_Model\ZoneList\Zone_List;
use Illuminate\Database\Eloquent\Model;

class Country_List extends Model
{
    public $timestamps = false;

    protected $table = 'Country_List';
    protected $fillable = [
        'id',
        'Country_Name',
        'Currency',
        'Country_Code'
    ];

    // public function zones()
    // {
    //     return $this->hasMany(Zone_List::class, 'Country_Id', 'id');
    // }
}
