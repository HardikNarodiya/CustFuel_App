<?php

namespace App\ORM_Model\Customer_Ledger\Methods;

interface CustomerLedgerInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = false): ?array;

    //For customer ledger report
    public function GetDataCustomerLedger($params, bool &$isfound);
}
