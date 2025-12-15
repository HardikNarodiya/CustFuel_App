<?php

namespace App\ORM_Model\ConnectionStatus\Methods;

interface ConnectionInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function GetOnlineSiteCount($sitelist): int;

    public function GetOfflineSiteCount($sitelist): int;
}
