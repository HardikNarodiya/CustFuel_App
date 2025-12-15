<?php

namespace App\ORM_Model\PumpList;

use App\ORM_Model\DispenserList\Dispenser_List;
use App\ORM_Model\NozzleList\Nozzle_List;
use App\ORM_Model\SiteList\Site_List;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pump_List extends Model
{
    use SoftDeletes;
    public $timestamps = false;

    protected $table = 'Pump_List';
    protected $fillable = [
        'Sid',
        'Pump_No',
        'Pump_Type',
        'Site_Id',
        'Type',
        'Loop_Id',
        'Phy_Add',
        'Price_Devider',
        'Amount_Devider',
        'Volume_Devider',
        'Meter_Devider',
        'Enable',
        'Status',
        'Status_Time',
        'DU_Id',
        'DU_No',
        'Du_Make',
        'FCS_Update',
        'Send_Config',        
        'NPND_Flag',
        'NPND_Type',
        'NPND_Value',
        'NANF_Flag',
        'Product_Low_Flag',
        'Water_High_Flag',
        'Pump_Test_Flag',
        'Pump_Test_Value',
        'Pump_Test_Time_Flag',
        'Pump_Test_Time',        
        'In_Delivery_Flag',
        'TT_Receipt_Lock_Flag',
        'TT_Receipt_Lock_Tm',
        'UID',
        'Update_Time',
        'Density_Lock_Flag',
        'Price_Lock_Flag',
        'Preset_Lock_Flag',
        'Density_Value',
        'Prest_Value',
        'Pump_Status',
        'Unit_Price',
        'Current_Volume',
        'Current_Amount',
        'DSM_No',
        'ITPS_Lock',
        'Preset_Lock',
        'Phy_Opt_Add',
        'Max_TrxVolume',
        'Min_TrxVolume',
        'Max_TrxAmount'
    ];
    
    public function site()
    {
        return $this->belongsTo(Site_List::class, 'id');
    }

    public function dispenser()
    {
        return $this->belongsTo(Dispenser_List::class, 'DU_Id', 'id');
    }

    public function nozzles()
    {
        return $this->hasMany(Nozzle_List::class, 'Pump_Id', 'id');
    }
}
