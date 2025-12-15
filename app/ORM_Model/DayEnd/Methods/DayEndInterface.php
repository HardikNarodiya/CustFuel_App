<?php

namespace App\ORM_Model\DayEnd\Methods;

interface DayEndInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function GetDayEndDetails(array $params = []): array;

    public function GetDayEndByCloseTime(array $params= []):array;
}
