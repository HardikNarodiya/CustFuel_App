<?php

namespace App\ORM_Model\TankChart\Methods;

interface TankChartInterface
{
    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function Remove($primarykey, bool &$isfound = true, int &$removecount = 0): bool;

    public function FindBySidTank($data, bool &$isfound = true): array;

    //Get Tank vol from height (from tank chart data)
    public function GetTankVolByHeight($params, bool &$isfound = true): array;

    //get dip list for dropdown 
    public function GetDipListBySidTankno($params, bool &$isfound = true): array;

    //get diplist for all tank by sid
    public function GetTankChartAllTankBySid($sid, bool &$isfound = true):array;
}
