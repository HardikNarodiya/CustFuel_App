<?php

namespace App\ORM_Model\PumpList\Methods;

interface PumpListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function UpdateInterlock($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function DeletePumpByPumpNo($params, int &$removecount = 0): bool;

    //Find Require DU No For Stock Transfer Site Wise
    public function FetchDUNoBySiteId($siteid, bool &$isfound = true): array;
}
