<?php

namespace App\ORM_Model\DeliveryData\Methods;

interface DeliveryDataInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindByDate($data, bool &$isfound = true): array;

    public function GetReconcilationDelivery(array $params = []): array;

    public function GetDivisionwiseReceipt(array $params, $sitelist, bool &$isfound = true): array;

    //for reconcilation report
    public function GetReconcilationDeliveryVol(array $params, bool &$isfound = true): array;
}
