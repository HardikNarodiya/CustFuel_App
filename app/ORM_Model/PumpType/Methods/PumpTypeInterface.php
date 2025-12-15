<?php

namespace App\ORM_Model\PumpType\Methods;

interface PumpTypeInterface
{
    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Select(bool &$isfound = true): ?array;

    public function GetPumpmakeBydutype($duType, bool &$isfound = true): ?array;
   
}
