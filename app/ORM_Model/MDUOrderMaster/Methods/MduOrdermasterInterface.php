<?php

namespace App\ORM_Model\MDUOrderMaster\Methods;

interface MduOrdermasterInterface
{

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function SelectAll(bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //Fetch Pending Orders For Index Page
    public function FetchPendingOrders(bool &$isfound = true): array;

    //Fetch pending order by custid limit 1
    public function GetPendingOrderByCustid($custid, bool &$isfound = true): array;

    //Find All Orders of Customer  for app
    public function GetAllOrdersByCustid($custid, bool &$isfound = true): array;

    //For Driver App Api find pending order
    public function FindPendingOrdersForDriver($params, bool &$isfound = true): array;
}
