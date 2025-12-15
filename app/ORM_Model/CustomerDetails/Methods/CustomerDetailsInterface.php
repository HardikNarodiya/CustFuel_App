<?php

namespace App\ORM_Model\CustomerDetails\Methods;

interface CustomerDetailsInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Search($primarykey, bool &$isfound = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    //Price Approve get selected site all customer
    public function FindAllSite($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //Get  customer list for Index page
    public function GetCustomerList($divisionlist, bool &$isfound = true): array;

    //Get  customer list for Index page(Only for Customer Index)
    public function GetCustomerListIndex($divisionIds, bool &$isfound = true);

    //Customer Delete Function
    public function DeleteCustomer($RowId, bool &$isfound = true, $removecount): bool;

    //Get only customer id, and name (For Order Generate)
    public function GetCustomer($divisionlist, bool &$isfound = true): array;

    //ddl cust in operation vehicle
    public function GetCustlistForVehicle($divisionlist, bool &$isfound = true): array;

    //get Customer_No from Customer_Details Table
    public function GetCustomerno(bool &$isfound = true): array;

    //get opening balance,customer_amount
    public function GetOrderLimitByCusid($cusid, bool &$isfound = true): array;

    //get cust price 
    public function GetCustPrice($data, bool &$isfound = true): array;

    //For Dashboard get Count of available balance
    public function GetAvalBalOfCustomer($customerId, bool &$issuccess = true): float;

    //get cust price for discount sale
    public function GetCustPriceForDiscountSale($data, bool &$isfound = true): array;

    public function customerdetails($data, bool &$isfound = true): array;

    //get data for Search GetSearchCustomerData
    public function GetSearchCustomerData($divisionlist, $list,  bool &$isfound = true);

    //get customer balance report
    public function GetDataCustomerBalance($divisionlist, $params, bool &$isfound): array;

    //get xlsx file of all customer
    public function ExportAllCustomer($divisionlist): array;

    //get customer balance data for creditlimit api
    public function GetCustomerBalanceDataForAPI($customerno, bool &$isfound = true): array;

    // MDU Customer
    // ****************************************************************************************************
    // Find MDU Customer For Index Page
    public function FindMDUCustomerIndex(bool &$isfound = true): array;

    // Find Customer List For MDU Customer vehicle Create/Update
    public function FindMDUCustomerList(bool &$isfound = true): array;
    // ****************************************************************************************************


    //Find Customer Profile for Customer App
    public function FetchCustomerDetailsforApp($customerId, bool &$isfound = true);

    //Find Customer Wallet for Customer App
    public function FetchCustomerWalletforApp($customerId, bool &$isfound = true);

    //find all customers for Common mail
    public function FindAllCustomersForMail(bool &$isfound = true): array;

    //This function is only use for DiscountPrice checkJob(27082025)
    public function VerifyCustDiscountPrice($params, bool &$isfound = true): array;
}
