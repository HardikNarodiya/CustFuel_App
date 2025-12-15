<?php

namespace App\ORM_Model\Deliverydata_Manual\Methods;

interface DeliveryDataManualInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindByDate($data, bool &$isfound = true): array;

    public function GetReconcilationDelivery(array $params = []): array;

    public function GetDivisionwiseReceipt(array $params, $sitelist, bool &$isfound = true): array;

    public function FindlastByArgument($data, bool &$isfound = true): array;


    public function lastRecordByProduct($data, bool &$isfound = true): array;


    public function DeleteRecord($primarykey, bool &$isfound = true): bool;

    //for offloading(Decandation) report
    public function GetOffloadingReportData($params, bool &$isfound = true): array;

    //Daily shift Data Report ->Stock Summary(Other Data take from deliveryDataManual table)
    public function getstocksummarydata($params, bool &$isfound = true): array;

    //manual decantation data display
    public function GetManualDecantationBySid($sid, bool &$isfound = true): array;

    //add btn in invoice , find sum of invoice qty by invoice no
    public function SelectSumInvoiceQtyByNo($invoice_data, bool &$isfound = true): array;

    //Offloading Approve Data Fetch
    public function GetPendingOffloadingByDate($sitelist, $params, bool &$isfound = true): array;

    //sum of all prev dnote's Invoice_Qty
    // public function GetPrevInvoiceQtyByInvoiceNo($params, bool &$isfound = true): array;

    //Find Approved status offloading for validate shiftend finalcheckpoint
    public function GetApprovedOffloadingBy($params, bool &$isfound): array;

    //find delivery for perticular shift product wise for shiftend finalcheckpoint
    public function FindDeliveryofShiftForVerify($params, bool &$isfound): array;

    //fetch offloading data for modification
    public function GetOffloadingForModification($params, bool &$isfound = true): array;
}
