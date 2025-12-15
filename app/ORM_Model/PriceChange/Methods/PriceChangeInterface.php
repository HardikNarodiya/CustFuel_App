<?php

namespace App\ORM_Model\PriceChange\Methods;

interface PriceChangeInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function GetRecordBYid($data, bool &$isfound = true): ?array;

    public function FetchPriceForRO($sid, $datetime, &$issuccess): array;

    public function FindPriceChangeById($sid, $productno, $datetime, &$issuccess): array;

    public function GetPendingPriceBySiteid($sitelist, bool &$isfound = true): array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    //This is use for Approve price by admin
    public function GetPendingPriceListForApprove($sitelist, bool &$isfound = true): array;

    //GK 27/11/2024
    public function getPriceChange($sitelist): array;

    //Fetch price list for apply which are scheduled by user
    public function GetSchedulePrice($SDate, bool &$isfound = true): array;

    //find last update price for manual sale (27032025)(Gaurav)
    public function FetchLastPriceForManualSale($params, bool &$isfound = true): array;
}
