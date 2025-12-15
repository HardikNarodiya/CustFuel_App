<?php

namespace App\ORM_Model\DispenserList\Methods;

interface DispenserListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function getdudetail($sid, bool &$isfound = true): array;

    public function FindDuDetailbyArgument($data, bool &$isfound = true): array;

    public function DeleteDispenserByDUNo($params, int &$removecount = 0): bool;

    public function getdustamping($sid, bool &$isfound = true): array;
}
