<?php

namespace App\ORM_Model\FirmwareUpdate;

interface FirmwareUpdateInterface
{
    public function FindFirstByArgument($data, bool &$isfound = true): array;
    
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;
}