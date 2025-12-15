<?php

namespace App\ORM_Model\Currency\Methods;

interface CurrencyInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function Getcurrencylist(bool &$isfound): ?array;

    //Find Currency exchange list
    public function FindExchangeCurrencyList(bool &$isfound = true): array;
}
