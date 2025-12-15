<?php

namespace App\ORM_Model\UserRole\Methods;

interface UserroleInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;
    
    public function Select(bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;
}
