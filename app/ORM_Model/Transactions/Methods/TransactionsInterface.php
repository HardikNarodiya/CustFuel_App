<?php

namespace App\ORM_Model\Transactions\Methods;

use Illuminate\Support\Arr;

interface TransactionsInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindTxnByDate($data, bool &$isfound = true): array;

    public function GetTransactionsForDailySales(array $params, array $sid): array;

    public function GetSalesSummary(array $datetime): array;

    public function GetTransactionTotalForDashboard($sitelist, &$issuccess): array;

    public function GetTransactionSumlastWeekForDashboard($sitelist, &$issuccess): array;

    public function GetTxnCountBucket($sitelist, bool &$isfound = true): array;

    public function GetMonthlySale($sitelist, bool &$isfound = true): array;

    public function GetTransactionForReconcilation(array $params = []): array;

    public function GetDivisionwiseIssue(array $params, $sitelist, bool &$isfound = true): array;

    public function GetKmpldata(array $params, bool &$isfound = true): array;

    //Tally sales report(Tally Relatad 1)
    public function GetTallySalesData(array $params, bool &$isfound = true): array;

    //Get Trnasactions Sum Mop wise Between Shift time for Attendent Balancing Fill
    public function GetTrxForAttendentBal($params, bool &$isfound = true): array;

    //Fetch Records For MOP change
    public function FetchTrxForMOPChange($params, bool &$isfound = true): array;

    //For excel trx MOP change
    public function FindTxnByDateForExcel($data, bool &$isfound = true): array;

    //Daily shift Data Report
    public function GetdailysummaryReport($params, bool &$isfound = true): array;

    //Daily shift Data Report
    public function GetdailysalessummaryReport($params, bool &$isfound = true): array;

    //Daily shift Data Report Card Sales according to Machine 
    public function Getmachinecardsales($params, bool &$isfound = true): array;

    //Find Difference of CARD and CREDID For CASH Data.
    public function GetDifferenceOfTrxForManualSale($params, bool &$isfound = true): array;

    //Find Total vol for dip sale in reconcilation report
    public function GetDayReconciliationTranVol($params, bool &$isfound = true): array;

    //Find Trx(Card,Credit) of Manual sites
    public function FetchManualSiteTrxForShiftEnd($params, bool &$isfound = true): array;

    //Save Manual Trx 
    public function SaveManualTrx(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    //Find sum of "Cash" trx when shift is closed
    public function GetSumOfCashTrx($params, bool &$isfound = true): array;

    //Find Tally data by TRX Id For manual Site (After CLosed Shift)(Tally Relatad 2)
    public function GetTallyDataByTrxId($params, bool &$isfound = true): array;

    //GK 27/11/2024
    public function gettodaytransaction($sitelist, &$issuccess): array;
    //GK 27/11/2024
    public function gettopsite($sitelist): array;
    //GK 27/11/2024
    public function totalsell($sitelist): array;
    //Find Trx List according to Shift data for Manual Sale
    public function FindManualShiftTrxData($params, bool &$isfound = true): array;

    //Find Product Summary for current month
    public function GetProductSummary($params, bool &$isfound = true): array;

    //Find trx list for trx update from modification page
    public function FetchTxnByShift($params, bool &$isfound = true): array;

    //Find trx by transaction table's id
    public function FetchTrxByTranid($params, bool &$isfound = true): array;

    //get latest transaction of cash for modification 
    public function LatestCashTransDetails($data, bool &$isfound = true): array;

    //update cash transaction for modification
    public function UpdateCashTransForModification($data);

    //update cash transaction for attendant change(old attendant)
    // public function UpdateCashInOldAttendant($data);

    public function checktransaction($params, $isfound): array;

    public function GetdashProductSummary($params, bool &$isfound = true): array;
    //Find Product Summary Dashboard for current month
    public function GetProductSummaryDashboard($params, bool &$isfound = true): array;

    //search trx by orderno
    public function FindTxnByOrderNo($orderno, bool &$isfound =  true): array;

    //Get MOP Wise Count Of Trx (CARD, CREDIT, MOBILEPAY)
    public function FetchCountOfMOPShiftTrx($params, bool &$isfound = true): array;

    //Daily Shift Report - Attendant Summary
    public function FindAttendantSummary($params, bool &$isfound =  true): array;

    //for trx update in bulk (shift data verified and update flag for tally data visible)
    public function UpdateTrxForShiftverification($params, bool &$isupdate = true): int;

    //update next shift's transaction when modify shift close time
    public function UpdateTrxDateByShift($data);

    //Find All CARD Type Which is saved in Trx Table
    public function FindCardTypesOfTrx(bool &$isfound = true): array;

    //Daily Sales Summary Report(12032025)
    public function GetDailySalesSummary($sitelist, $data, $isfound): array;
    // *********************************************************************************
    public function GetTallySalesDataTEST(array $params, bool &$isfound = true): array;
    // *********************************************************************************

    //Find cash for this attendant by site use for Stock Transfer
    public function Fetchcash($findcash, bool &$isfound = true): array;

    public function GetDailyTrnDSMData($params, bool &$isfound =  true): array;

    //MTD Summary Report
    public function GetMTDSummaryData($params, bool &$isfound =  true): array;

    //Approve - Get Finance Data 
    public function GetFinanceDatForApprove($params, bool &$isfound = true): array;

    //for irregular trx
    public function FindirregularTxnByDate($data, bool &$isfound = true): array;
}
