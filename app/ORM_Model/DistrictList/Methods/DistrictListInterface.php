<?php

namespace App\ORM_Model\DistrictList\Methods;

interface DistrictListInterface
{
    public function FindByArgument($data, bool &$isfound = true): array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function Select(bool &$isfound = true): ?array;
}
