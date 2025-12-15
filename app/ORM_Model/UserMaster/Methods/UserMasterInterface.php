<?php

namespace App\ORM_Model\UserMaster\Methods;

use Illuminate\Database\Eloquent\Collection;

interface UserMasterInterface
{
    public function Select($sitelist, bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function DeleteUser($RowId, bool &$isfound = true, $removecount): bool;

    //Find Attendant List For Stock Transfer Site Wise
    public function FetchAttendantBySiteId($siteid, bool &$isfound = true): array;
}
