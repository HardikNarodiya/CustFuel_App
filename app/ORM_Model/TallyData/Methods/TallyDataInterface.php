<?php

namespace App\ORM_Model\TallyData\Methods;

use App\ORM_Model\ORM_Contract\ModelContract;

interface TallyDataInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function FindByROCode($sitecode, &$issuccess): array;

    public function Select($sitelist, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;   // used in api

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //Get last record of tally report
    public function GetLastRecordofTally($sitecode, bool &$isfound = true): array;

    //Get tally Record For report
    public function FindTallyDataByDate($params, bool &$isfound = true): array;

    // Get Max Date of Connected Sites Record 
    public function LastMaxDateRecord(): ?string;

    //Delete Data after a perticular date
    public function DeleteTallyData($params, bool &$issuccess = true): bool;

    // Get Max Date of All Sites (It is used after MOP change)
    public function LastMaxDateOfTallyBySite($siteId): ?string;

    //This funciton will be use in Tallymanin.. controller for after closed shift Card Trx
    public function FindCardTallyRowOfClosedShift($params, bool &$isfound = true): array;

    //it is use when user select Date and update tally from Maintenance Page
    public function DeleteTallyDataMaintenance($date, bool &$issuccess = true): bool;

    //modification - tally data
    public function FetchTallyTrxDataForModification($params, bool &$isfound = true): array;

    //Delete Data Shift Wise From Modification
    public function DeleteDataByModification($params, bool &$issuccess = true): bool;
}
