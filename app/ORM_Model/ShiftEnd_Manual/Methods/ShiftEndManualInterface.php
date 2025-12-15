<?php

namespace App\ORM_Model\ShiftEnd_Manual\Methods;

interface ShiftEndManualInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    //Update ShiftJson(10022025)(Gaurav)
    public function UpdateShiftJson($primarykey, array $params, bool &$issaved = true): ?bool;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function GetShiftList(array $params): array;

    //Get shift list for Report
    public function GetShiftBySite($siteid, bool &$isfound = true): array;

    //Get closed shift for shift change vue table
    public function GetClosedShiftBySite($siteid, bool &$isfound = true): array;

    //Find Last shift data for update end tot..
    public function FindLastShiftData($params, bool &$isfound = true): array;

    //For Attendent Bal. Find Shift Id List By Date
    public function GetShiftByOpenTime($params, bool &$isfound = true): array;

    //shift data report
    public function GetShiftAttendentData($params, bool &$isfound = true): array;

    //Daily shift Data Report
    public function GetDailyShiftData($params, bool &$isfound = true): array;

    //Daily shift data report ->DSM_Deposit_Json
    public function GetDailyShiftDSMData($params, bool &$isfound = true): array;

    //DSM_Deposit_Json shift data Attendant Balancing
    public function GetDSMDepositData($params, bool &$isfound = true): array;

    //Daily shift Data Report ->Stock Summary
    public function GetdailystocksummaryReport($params, bool &$isfound = true): array;

    //get all shift(ope/close) for manual sale entry
    public function GetShiftListForManualSite($params, bool &$isfound = true): array;

    //shift data for manual sale difference
    public function GetManualSiteShiftDifference($params, bool &$isfound = true): array;

    //Get Shift for Tally report
    public function GetShiftForTally($params, bool &$isfound = true): array;

    public function ShiftCountBySid($params, bool &$isfound = true): array;

    // get last Shift connected Site it is used in ro_trx api
    public function GetShiftIdByTrxDate($params, bool &$isfound = true): array;

    //For manual site tally data fetch last close data
    public function LastCloseShiftIdBySid($params, bool &$isfound = true): array;

    //Get shift list for Report(trx)
    public function GetShiftForReport(array $params, bool &$isfound = true): array;

    //Fetch Site Shifts OpenDates
    public function GetSiteShiftOpenDates($rocode, bool &$isfound = true): array;

    //fetch site ids for todays open shift
    public function GetAllLastOpenShifts($ismrng, bool &$isfound = true): array;

    //reconcilation report
    public function GetShiftendManualList(array $params): array;

    //shiftlist ddl by site id in transaction modification
    public function FetchShiftListBySid(array $data, $isfound): array;

    //Shift End Report
    public function GetShiftEndReport($sitelist, array $data, bool &$isfound = true): array;

    //Fetch Shift Json by site and shift
    public function GetShiftJsonByShift($params, bool &$isfound = true): array;

    //Fetch Shift List For ShiftEnd Final Check Point
    public function FetchShiftListForFinalCheck($params, bool &$isfound = true): array;

    //get shift row for manual sale to filter attendant (20022025)
    public function FetchShiftByShiftId($params, bool &$isfound = true): array;

    //update endtot - pump modification
    public function UpdatePumpJsonForModifyEndTot($data, bool &$issaved = true);

    //fetch next shift's end tot
    public function FetchNextShiftEndTot($data, bool &$isfound = true): array;

    //update end vol - tank modification
    public function UpdateTankJsonForModifyEndVol($data, bool &$issaved = true);

    //Find Tank_Json Vol data for Check offloading 
    public function FindTankJsonDataVol($params, bool &$isfound = true): array;

    // Report - Attendant Wise Report
    public function GetAttendantwisereport($params, bool &$isfound = true): array;

    // get All Shifts list for shiftdata verify
    public function GetShiftsForApprove($params, bool &$isfound = true): array;

    //Get Shfit Closed List For Report Like(DSR(Daily sales),shift data report)
    public function GetClosedShiftBySiteForReport($params, bool &$isfound = true): array;

    //modification- automation - tank modification
    public function UpdateEndVolInTankJsonAutoSite($data, bool &$isfound = true);

    //modification - automation - pump modification
    public function UpdateAutoPumpJsonForModifyEndTot($data, bool &$issaved = true);

    //fetch next shift's end tot
    public function FetchNextShiftEndTotAutoSite($data, bool &$isfound = true): array;
}
