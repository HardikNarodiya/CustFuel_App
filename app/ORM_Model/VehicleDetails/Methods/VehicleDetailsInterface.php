<?php

namespace App\ORM_Model\VehicleDetails\Methods;

interface VehicleDetailsInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //Get  vehicle list 
    public function GetVehicleList($divisionlist, bool &$isfound = true): array;

    //get vehicle list by cust 
    public function getVehicleByCustId($custid, bool &$isfound = true): array;

    //get driver info by vehicle
    public function getDriverByVehicleId($vehicleid, bool &$isfound = true): array;

    //get data for Search GetSearchVehicleData
    public function GetSearchVehicleData($divisionlist, $list,  bool &$isfound = true): array;

    //For Order Fetch all driver details for certain customer
    public function getDriverByCustId($params, bool &$isfound = true): array;

    //Delete Vehicle
    public function DeleteVehicle($vehiclerowid): bool;

    //MDU Customer Vehicle list
    public function FindMDUCustomerVehicleIndex(bool &$isfound = true): array;
}
