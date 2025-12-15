<?php

namespace App\ORM_Model\CustomerTemp\Methods;

interface CustomerTempInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //New Registration fetch for Approve 
    public function GetNewregistration(bool &$isfound = true): array;

    //New Registration for Approve
    public function Approveregistration($id, bool &$isfound = true): array;

    //New Registration for Reject
    public function Rejectregistration($params, bool &$isfound = true): array;

    //Update Registration Documentation
    public function updatephotowithalldata($loginId, $storedFilePaths): array;
}
