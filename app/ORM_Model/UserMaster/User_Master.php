<?php

namespace App\ORM_Model\UserMaster;

use App\ORM_Model\SiteList\Site_List;
use Illuminate\Database\Eloquent\Model;

class User_Master extends Model
{
    public $timestamps = false;

    protected $table = 'User_Master';

    protected $fillable = [
        'Sid',
        'Site_Id',
        'First_Name',
        'Last_Name',
        'Login_Id',
        'Password',
        'Role_Id',
        'User_Level',
        'Access',
        'Tag_Id',
        'Credit_Limit',
        'Current_Balance',
        'State',
        'Created_By',
        'Created_Date',
        'Updated_By',
        'Updated_Date'
    ];
    public function SiteName()
    {
        return $this->belongsTo(Site_List::class, 'Site_Id', 'Site_Id')->select("Site_Id", "Site_Name");
    }
}