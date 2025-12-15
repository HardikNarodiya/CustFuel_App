<?php

namespace App\ORM_Model\DriverMaster\Methods;

interface DriverMasterInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function GetDriverCount($sitelist, bool &$isfound): int;
}
