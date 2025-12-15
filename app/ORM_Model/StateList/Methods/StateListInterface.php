<?php

namespace App\ORM_Model\StateList\Methods;

interface StateListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;
}
