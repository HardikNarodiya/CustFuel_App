<?php

namespace App\ORM_Model\NozzleList\Methods;

interface NozzleListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function DeleteNozzleByPump($params, int &$removecount = 0): bool;

    public function GetNozzleCount($sitelist, bool &$isfound): int;

    //For manual site get pump,nozzle,tank details
    public function GetSitePumpDetails($siteId, bool $isfound = true): array;
}
