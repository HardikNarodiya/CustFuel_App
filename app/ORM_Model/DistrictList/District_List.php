<?php

namespace App\ORM_Model\DistrictList;

use App\ORM_Model\SiteList\Site_List;
use App\ORM_Model\StateList\State_List;
use Illuminate\Database\Eloquent\Model;

class District_List extends Model
{
    public $timestamps = false;

    protected $table = 'District_List';
    protected $fillable = [
        'State_Id',
        'District_Name',
        'District_Code'
    ];

    public function state()
    {
        return $this->belongsTo(State_List::class, 'State_Id', 'id');
    }

    public function sites()
    {
        return $this->hasMany(Site_List::class, 'id', 'District_Id');
    }
}
