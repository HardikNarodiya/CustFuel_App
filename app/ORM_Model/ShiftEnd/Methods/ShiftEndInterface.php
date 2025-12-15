<?php

namespace App\ORM_Model\ShiftEnd\Methods;

interface ShiftEndInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function GetShiftList(array $params): array;
    //Get shift list for Report
    public function GetShiftBySite(array $params, bool &$isfound = true): array;
}
