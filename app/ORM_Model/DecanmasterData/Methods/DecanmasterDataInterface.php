<?php

namespace App\ORM_Model\DecanmasterData\Methods;

interface DecanmasterDataInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindByDate($data, bool &$isfound = true): array;

    public function GetReconcilationDelivery(array $params = []): array;

    public function GetDivisionwiseReceipt(array $params, $sitelist, bool &$isfound = true): array;

    // public function CheckStatus (array $params):array;
}
