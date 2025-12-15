<?php

namespace App\ORM_Model\MDUMaster\Methods;

interface MduMasterInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    // Find MDU For Index Page
    public function FindMDUIndex(bool &$isfound = true): array;

    //Find MDU list for Map MDU(Bowser) for order
    public function FetchMDUList(bool &$isfound = true): array;
}
