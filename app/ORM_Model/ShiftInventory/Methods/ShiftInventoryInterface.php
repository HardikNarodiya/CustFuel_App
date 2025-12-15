<?php

namespace App\ORM_Model\ShiftInventory\Methods;

interface ShiftInventoryInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function GetShiftInventory(array $id = [], $sid): array;

    //update data when modify in tank reading 
    public function UpdateShiftInvenForTankModify($data, bool &$issaved = true): bool;
}
