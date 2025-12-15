<?php

namespace App\ORM_Model\OrderMaster\Methods;

interface OrderMasterInterface
{
    public function Save(array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function Update($primarykey, array $params, bool &$issaved = true, bool $isreturn = true): ?array;

    public function FindFirstByArgument($data, bool &$isfound = true): array;

    public function FindByArgument($data, bool &$isfound = true): array;

    //order list for admin
    public function GetOrdlistForAdmin(bool &$isfound = true): array;

    //get last order number
    public function SelectLastorderByCustomer($custid, bool &$isfound = true): array;

    //get last order number For API
    public function SelectLastorderByCustomerAPI($custid, bool &$isfound = true): array;

    //search order for cancel 
    public function Search($id, bool &$isfound = true): array;

    //canceled orderlist 
    public function CanceledorderedList($sitelist, $custoid, bool &$isfound = true): array;

    //completed orderlist
    public function CompletedorderList($sitelist, $custoid, bool &$isfound = true): array;

    //processing orderlist
    public function ProcessingorderList($sitelist, $custoid, bool &$isfound = true): array;

    // get pending amount by cus
    public function GetPendingAmtByCus($custoid, bool &$isfound = true): array;

    //get pending Order For API by(Rocode and OrderNo)
    public function GetPendingOrderByRocode(array $params, bool &$isfound = true): array;

    //Get Order Count For Dashboard (All_Order,Pending,complete)
    public function GetCustomerOrderCount($customerId, $Role_Id, bool &$issuccess = true): array;

    //Get order For API
    public function GetOrderbyOrderId($orderno, bool &$isfound = true);

    //get order data for edit
    public function GetOrderUpdateData($orderid, bool &$isfound = true): array;

    //verify in manual sale when mop =  credit
    public function GetOrderByOTPOrderNo($params, $isfound): array;

    //GK 27/11/2024
    public function getdata($sitelist): array;

    //GK 27/11/2024
    public function getordercount($sitelist): array;

    //GK 30/11/2024
    public function getvehiclebyorder(): array;

    //GK 30/11/2024
    public function getmonthbyorder(): array;

    //GK 05/04/2025
    public function Getlastweekorder(): array;

    //cancel order older than 5 days by cronjob(27/02/2025)
    public function CancelOlderOrdersBycron(bool &$issaved = true);

    // Cancel order when price changes — all pending orders for that site will be updated
    public function GetUpdate($getsiteorder, $updatesiteorder, $issaved);

    //search order -processing,completed,canceled - for customer login
    public function SearchOrderByorderno($params, bool &$isfound = true): array;

    //get Order details for API order status For (Karan Special)
    public function GetOrderStatusForAPI($params, bool &$isfound = true): array;

    //processing orderlist for excel
    public function ProcessingorderListForExcel($sitelist, $custoid, bool &$isfound = true): array;

    //completed  orderlist for excel
    public function CompletedorderListForExcel($sitelist, $custoid, bool &$isfound = true): array;

    //canceled  orderlist for excel
    public function CanceledorderListForExcel($sitelist, $custoid, bool &$isfound = true): array;

    //Find Order with Customer Disount vlaue
    public function FindOrderWithCustDiscount($params, bool &$isfound = true): array;
}
