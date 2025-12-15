<?php

namespace App\ORM_Model\SiteList;

use App\ORM_Model\ConnectionStatus\ConnectionStatus;
use App\ORM_Model\PumpList\Pump_List;
use App\ORM_Model\TankList\Tank_List;
use Illuminate\Database\Eloquent\Model;

class Site_List extends Model
{
    public $timestamps = false;

    protected $table = 'Site_List';

    protected $fillable = [
        'Site_Id',
        'Site_Name',
        'Site_Type',
        'Site_Group',
        'Dealer_Name',
        'Address1',
        'Address2',
        'Address3',
        'City',
        'Pincode',
        'Mobile_No',
        'Contact',
        'Email',
        'Ip_Address',
        'SAP_Code',
        'Depo_No',
        'TCFA_Code',
        'Country_Id',
        'Country',
        'State_Id',
        'State_Code',
        'State',
        'District_Id',
        'District',
        'Division_Id',
        'Division',
        'Zone_Code',
        'Zone_Id',
        'Zone',
        'FCS_Update',
        'Send_Config',
        'Create_By',
        'Create_Date',
        'Modified_By',
        'Modified_Date',
        'Version',
        'FCC_Version',
        'COD_Time',
        'COD_Status',
        'CODUpdate_By',
        'CODUpdate_Date',
        'Longitude',
        'Latitude',
        'Sales_Area',
        'Is_Active',
        'isManual',
        'isPumptest',
        'isTankchartAvl', // 0 - no chart for site, 1- tank chart available for site
        'Target_Sale',
        'Petty_Cash'
    ];

    public function pump()
    {
        return $this->hasMany(Pump_List::class, 'Sid');
    }
    public function tank()
    {
        return $this->hasMany(Tank_List::class, 'Sid');
    }
    public function connection()
    {
        return $this->hasOne(ConnectionStatus::class, 'Sid');
    }
}
