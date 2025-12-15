<?php

namespace App\ORM_Model\ParaConfig\Methods;

interface ParaConfigInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function GetLoadedPortList(bool &$isfound = true): array;

    //Find Currency exchange list
    public function FindExchangeCurrencyList(bool &$isfound = true): array;
}
