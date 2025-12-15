<?php

namespace App\ORM_Model\DuType\Methods;

interface DuTypeInterface
{
    public function Select(bool &$isfound = true): ?array;
}
