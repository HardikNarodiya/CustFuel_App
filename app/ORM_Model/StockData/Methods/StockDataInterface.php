<?php

namespace App\ORM_Model\StockData\Methods;

interface StockDataInterface
{
    // public function FindStocByDayId($sid, $dayid, $tankno, &$issuccess): array;

    // public function SaveStockData(array $params): bool;

    // public function UpdateStockData(array $params): bool;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function GetStockData(array $id = [], $sid): array;
}
