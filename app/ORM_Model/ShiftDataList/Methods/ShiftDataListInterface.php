<?php

namespace App\ORM_Model\ShiftDataList\Methods;


interface ShiftDataListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindByDate($data, bool &$isfound = true): array;

    //shift data report
    public function GetShiftData($params, bool &$isfound = true): array;

    //shift list ddl
    public function GetShiftList($params, bool &$isfound = true): array;
}
