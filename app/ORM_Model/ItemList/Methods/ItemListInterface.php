<?php

namespace App\ORM_Model\ItemList\Methods;

interface ItemListInterface
{
    public function GetItemBySAPCode(string $sapcode, &$issuccess): array;

    public function SaveItemDetails(array $params, &$issuccess): bool;

    public function UpdateItemDetails(array $params, &$issuccess): bool;

    public function GetItemById($itemid, &$issuccess): array;

    public function GetAllItemDetails(&$issuccess): array;

    public function GetLastStoredGlobalId(&$issuccess);
}
