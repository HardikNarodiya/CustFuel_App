<?php

namespace App\ORM_Model\Inventory\Methods;

interface InventoryInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindByDate($data, bool &$isfound = true): array;
    
    //get hourly Inventory data
    public function Findhourlyinventory($data, bool &$isfound = true): array;

    public function GetStockTotalForDashboard($sitelist,&$issuccess): array;

    //get opening stock and closing stock
    public function GetReconcilationVol(array $params, bool &$isfound = true): array;
}
