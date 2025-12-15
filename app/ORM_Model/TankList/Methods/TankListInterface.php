<?php

namespace App\ORM_Model\TankList\Methods;

interface TankListInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function GetTankCount($sitelist, bool &$isfound): int;

    //fetch Tank details for check while shift close or change
    public function GetTankBySiteId($siteid, bool &$isfound): array;

    //Find Tank list by site id for (offloading)
    public function GetTankDetailsBySiteId($siteid, bool &$isfound = true): array;

    //Find Product details by tank no
    public function FindProductByTankNo($data_product, bool &$isfound = true): array;

    //Find Tank deatils for site config. index
    public function FindTanksForIndex($findby, bool &$isfound = true): array;
}
