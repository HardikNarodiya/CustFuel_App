<?php

namespace App\ORM_Model\Smart_Invoice\Methods;

interface SmartInvoiceInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function FindByROCode($sitecode, &$issuccess): array;

    public function Select($sitelist, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;
}
