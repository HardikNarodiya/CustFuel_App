<?php

namespace App\ORM_Model\Users\Methods;

interface UsersInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function SearchOrFail($primarykey, bool &$isfound = true): ?array;

    public function Select(bool &$isfound = true): ?array;

    public function FindByArgument($data, bool &$isfound = true): array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function DeleteUser($userid): bool;

    public function Deleteformuser($userregisterdetails): bool;

    public function SelectAuthorised($divisionlist, bool &$isfound = true): ?array;

    //get Customer_Authorised from Authoried
    public function GetCustomerAuthorised($params, bool &$isfound = true): array;

    public function DeleteUserByCustid($Custid): bool;

    //GK 27/11/2024
    public function Updatefavpage($Data): bool;

    //find karan user mobile no
    public function FindKaranMobileNo(bool &$isfound = true): ?array;

    //get data for Search GetSearchUserData
    public function GetSearchUserData($list,  bool &$isfound = true): array;

    //For Password Change (Customer)
    public function Selectbyid($data, bool &$isfound = true): ?array;

    //For Password Change (Customer)
    public function Selectbyloginid($data, bool &$isfound = true): ?array;

    //For cahnge User Password
    public function HashCheckPassword($id, $password): bool;

    //Create order api - find id of customer by customer no
    public function FinduseridByCustNo($customerno, $isfound): array;

    //Update Registration Documentation
    public function updatephoto($loginId, $storedFilePaths): array;
}
